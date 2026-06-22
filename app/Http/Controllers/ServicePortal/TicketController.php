<?php

namespace App\Http\Controllers\ServicePortal;

use App\Http\Requests\ServicePortal\TicketRequest;
use App\Http\Controllers\Controller;
use App\Models\ServiceTicket;
use App\Models\ServiceTicketResponse;
use App\Models\ServiceUser;
use App\Mail\ServiceMail;
use App\Mail\ServiceTicketRepliedMail;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TicketController extends Controller
{
    /**
     * Show form for creating a ticket as an authenticated user.
     */
    public function create()
    {
        $user = Auth::guard('service')->user();
        return view('service.tickets.create', compact('user'));
    }

    /**
     * Search products for Select2 AJAX.
     */
    public function searchProducts(Request $request)
    {
        $search = $request->input('q');

        $query = Product::where('status', 1);

        if ($search) {
            $query->where('productname', 'like', '%' . $search . '%');
        }

        $products = $query->orderBy('id', 'desc')->paginate(10);

        $results = [];
        foreach ($products as $product) {
            $results[] = [
                'id' => $product->productname,
                'text' => $product->productname,
            ];
        }

        if (!$products->hasMorePages()) {
            $results[] = [
                'id' => 'Other',
                'text' => 'Other',
            ];
        }

        return response()->json([
            'results' => $results,
            'pagination' => [
                'more' => $products->hasMorePages()
            ]
        ]);
    }

    /**
     * Store a new ticket for an authenticated user.
     */
    public function store(TicketRequest $request)
    {
        $user = Auth::guard('service')->user();

        $filePath = null;
        if ($request->hasFile('file_attachment')) {
            $filePath = $request->file('file_attachment')->store('uploads/service_tickets', 'public');
        }

        $year = date('Y');
        $count = ServiceTicket::where('ticket_number', 'like', 'TK-' . $year . '%')->count();
        $sequence = str_pad($count + 1, 4, '0', STR_PAD_LEFT);
        $ticketNumber = 'TK-' . $year . $sequence;
        while (ServiceTicket::where('ticket_number', $ticketNumber)->exists()) {
            $count++;
            $sequence = str_pad($count + 1, 4, '0', STR_PAD_LEFT);
            $ticketNumber = 'TK-' . $year . $sequence;
        }

        $productName = $request->product_name;
        if ($productName === 'Other' && $request->filled('product_name_other')) {
            $productName = $request->product_name_other;
        }

        $ticket = ServiceTicket::create([
            'ticket_number' => $ticketNumber,
            'service_user_id' => $user->id,
            'contact_name' => $user->name,
            'phone' => $user->phone ?? '',
            'phone_updates' => $user->phone_updates,
            'email' => $user->email,
            'company_name' => $user->company_name ?? '',
            'service_address' => $user->service_address ?? '',
            'subject' => $request->subject,
            'description' => $request->description,
            'product_name' => $productName,
            'serial_number' => $request->serial_number,
            'file_path' => $filePath,
            'status' => 'Open',
        ]);

        // Send Email to Admin (matching config settings in IndexController)
        $this->notifyAdminOfNewTicket($ticket);

        return redirect()->route('service.tickets.show', $ticket->id)->with('success', 'Ticket created successfully! Reference: ' . $ticketNumber);
    }

    /**
     * Show ticket conversation details.
     */
    public function show($id)
    {
        $user = Auth::guard('service')->user();
        $ticket = ServiceTicket::with('responses')->findOrFail($id);

        // Access check: Ensure user owns the ticket by ID or matching email address
        if ($ticket->service_user_id !== $user->id && strtolower($ticket->email) !== strtolower($user->email)) {
            abort(403, 'Unauthorized access.');
        }

        return view('service.tickets.show', compact('ticket'));
    }

    /**
     * Post a reply to the ticket.
     */
    public function reply(Request $request, $id)
    {
        $user = Auth::guard('service')->user();
        $ticket = ServiceTicket::findOrFail($id);

        // Access check
        if ($ticket->service_user_id !== $user->id && strtolower($ticket->email) !== strtolower($user->email)) {
            abort(403, 'Unauthorized access.');
        }

        $request->validate([
            'message' => 'required|string',
            'file_attachment' => 'nullable|file|mimes:jpeg,png,jpg,gif,webp,mp4,mov,avi,pdf,zip,doc,docx|max:5120',
        ]);

        $filePath = null;
        if ($request->hasFile('file_attachment')) {
            $filePath = $request->file('file_attachment')->store('uploads/service_tickets', 'public');
        }

        $response = ServiceTicketResponse::create([
            'service_ticket_id' => $ticket->id,
            'sender_type' => 'user',
            'sender_id' => $user->id,
            'sender_name' => $user->name,
            'message' => $request->message,
            'file_path' => $filePath,
        ]);

        // Re-open ticket if it was resolved/closed
        if (in_array($ticket->status, ['Resolved', 'Closed'])) {
            $ticket->update(['status' => 'Open']);
        } else {
            // Touch timestamp to track activity
            $ticket->touch();
        }

        // Notify Admins
        try {
            $adminEmail = env('SERVICE_EMAIL', env('ADMIN_EMAIL', 'sales@cancard.com'));
            Mail::mailer('service')->to($adminEmail)->send(new ServiceTicketRepliedMail($ticket, $response, 'Admin', true));
        } catch (\Exception $e) {
            \Log::error('Failed to send service reply email to admin: ' . $e->getMessage());
        }

        return back()->with('success', 'Reply posted successfully.');
    }

    /**
     * Mark the ticket as Closed.
     */
    public function close($id)
    {
        $user = Auth::guard('service')->user();
        $ticket = ServiceTicket::findOrFail($id);

        // Access check
        if ($ticket->service_user_id !== $user->id && strtolower($ticket->email) !== strtolower($user->email)) {
            abort(403, 'Unauthorized access.');
        }

        $ticket->update(['status' => 'Closed']);

        // Post a system response comment
        ServiceTicketResponse::create([
            'service_ticket_id' => $ticket->id,
            'sender_type' => 'user',
            'sender_id' => $user->id,
            'sender_name' => $user->name,
            'message' => '=== Ticket marked as Closed by Customer ===',
        ]);

        return back()->with('success', 'Ticket has been closed.');
    }

    /**
     * Helper to send new ticket details to admin.
     */
    private function notifyAdminOfNewTicket(ServiceTicket $ticket)
    {
        $details = [
            'fullname' => $ticket->contact_name,
            'company_name' => $ticket->company_name,
            'address' => $ticket->service_address,
            'product_name' => $ticket->product_name,
            'product_type' => $ticket->serial_number, // We map serial_number into this parameter
            'issue' => $ticket->subject,
            'visit_date' => $ticket->created_at->format('Y-m-d'),
            'service_type' => 'Portal Submission',
            'email' => $ticket->email,
            'phoneno' => $ticket->phone,
            'comment' => $ticket->description,
            'product_image_path' => $ticket->file_path,
        ];

        try {
            $adminEmail = env('SERVICE_EMAIL', env('ADMIN_EMAIL', 'sales@cancard.com'));
            $otherEmail = env('OTHER_EMAIL', 'gmodak@cancard.com');
            
            Mail::mailer('service')->to($adminEmail)->send(new ServiceMail($details));
            Mail::mailer('service')->to($otherEmail)->send(new ServiceMail($details));
        } catch (\Exception $e) {
            \Log::error('Failed to notify admins of new ticket ' . $ticket->ticket_number . ': ' . $e->getMessage());
        }
    }
}
