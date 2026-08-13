<?php

namespace App\Http\Controllers\ServicePortal;

use App\Http\Requests\ServicePortal\TicketRequest;
use App\Http\Controllers\Controller;
use App\Models\ServiceTicket;
use App\Models\ServiceTicketResponse;
use App\Models\User;
use App\Mail\ServiceMail;
use App\Mail\ServiceTicketRepliedMail;
use App\Mail\ServiceTicketInternalNotificationMail;
use App\Mail\ServiceTicketCustomerNotificationMail;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TicketController extends Controller
{
    /**
     * Display the service ticket history list.
     */
    public function index()
    {
        $user = Auth::user();
        
        // Find tickets matching user's ID or email address for metrics
        $allTickets = ServiceTicket::where(function($q) use ($user) {
            $q->where('service_user_id', $user->id)
              ->orWhere('email', $user->email);
        })->get();

        // Calculate simple dashboard metrics based on all tickets
        $metrics = [
            'total' => $allTickets->count(),
            'open' => $allTickets->whereIn('status', ['Open', 'In Progress', 'Pending Customer'])->count(),
            'resolved' => $allTickets->whereIn('status', ['Resolved', 'Closed'])->count(),
        ];

        // Build filtered paginated query
        $query = ServiceTicket::where(function($q) use ($user) {
            $q->where('service_user_id', $user->id)
              ->orWhere('email', $user->email);
        });

        $status = request('status');
        if ($status && $status !== 'all') {
            $statusMap = [
                'open' => 'Open',
                'inprogress' => 'In Progress',
                'pendingcustomer' => 'Pending Customer',
                'resolved' => 'Resolved',
                'closed' => 'Closed',
            ];
            if (isset($statusMap[$status])) {
                $query->where('status', $statusMap[$status]);
            }
        }

        $tickets = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view('frontend.myaccount.service-tickets.index', compact('tickets', 'metrics'));
    }

    /**
     * Show form for creating a ticket as an authenticated user.
     */
    public function create()
    {
        $user = Auth::user();
        return view('frontend.myaccount.service-tickets.create', compact('user'));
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
        $user = Auth::user();

        $filePaths = [];
        if ($request->has('file_attachment') || $request->hasFile('file_attachment')) {
            $attachments = $request->file_attachment;
            if (is_array($attachments)) {
                foreach ($attachments as $item) {
                    if ($item instanceof \Illuminate\Http\UploadedFile) {
                        $filePaths[] = $item->store('uploads/service_tickets', 'public');
                    } elseif (is_string($item) && !empty($item)) {
                        $filePaths[] = $item;
                    }
                }
            }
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

        // Resolve regular user's default address as service address
        $defaultAddress = $user->addresses()->where('is_default', 1)->first() ?? $user->addresses()->first();
        $serviceAddress = '';
        if ($defaultAddress) {
            $serviceAddress = trim(implode(', ', array_filter([
                $defaultAddress->address1,
                $defaultAddress->address2,
                $defaultAddress->city,
                $defaultAddress->province_id ?? $defaultAddress->province,
                $defaultAddress->zipcode,
                $defaultAddress->country_id ?? $defaultAddress->country,
            ])));
        }

        $ticket = ServiceTicket::create([
            'ticket_number' => $ticketNumber,
            'service_user_id' => $user->id,
            'contact_name' => $user->name,
            'phone' => $user->phoneno ?? '',
            'phone_updates' => $request->has('phone_updates') ? true : false,
            'email' => $user->email,
            'company_name' => $user->company ?? '',
            'service_address' => $serviceAddress,
            'subject' => $request->subject,
            'description' => $request->description,
            'product_name' => $productName,
            'serial_number' => $request->serial_number,
            'file_path' => !empty($filePaths) ? $filePaths : null,
            'status' => 'Open',
        ]);

        // Send Email to Admin (matching config settings in IndexController)
        $this->notifyAdminOfNewTicket($ticket);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'status' => 'success',
                'message' => 'Ticket created successfully! Reference: ' . $ticketNumber,
                'url' => route('service-ticket.show', $ticket->id),
            ]);
        }

        return redirect()->route('service-ticket.show', $ticket->id)->with('success', 'Ticket created successfully! Reference: ' . $ticketNumber);
    }

    /**
     * Show ticket conversation details.
     */
    public function show($id)
    {
        $user = Auth::user();
        $ticket = ServiceTicket::with('responses')->findOrFail($id);

        // Access check: Ensure user owns the ticket by ID or matching email address
        if ($ticket->service_user_id !== $user->id && strtolower($ticket->email) !== strtolower($user->email)) {
            abort(403, 'Unauthorized access.');
        }

        return view('frontend.myaccount.service-tickets.show', compact('ticket'));
    }

    /**
     * Post a reply to the ticket.
     */
    public function reply(Request $request, $id)
    {
        $user = Auth::user();
        $ticket = ServiceTicket::findOrFail($id);

        // Access check
        if ($ticket->service_user_id !== $user->id && strtolower($ticket->email) !== strtolower($user->email)) {
            abort(403, 'Unauthorized access.');
        }

        $request->validate([
            'message' => 'required|string',
            'file_attachment' => 'nullable|array',
            'file_attachment.*' => 'nullable|max:30720',
        ]);

        $filePaths = [];
        if ($request->has('file_attachment') || $request->hasFile('file_attachment')) {
            $attachments = $request->file_attachment;
            if (is_array($attachments)) {
                foreach ($attachments as $item) {
                    if ($item instanceof \Illuminate\Http\UploadedFile) {
                        $filePaths[] = $item->store('uploads/service_tickets', 'public');
                    } elseif (is_string($item) && !empty($item)) {
                        $filePaths[] = $item;
                    }
                }
            }
        }

        $response = ServiceTicketResponse::create([
            'service_ticket_id' => $ticket->id,
            'sender_type' => 'user',
            'sender_id' => $user->id,
            'sender_name' => $user->name,
            'message' => $request->message,
            'file_path' => !empty($filePaths) ? $filePaths : null,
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
        $user = Auth::user();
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
     * Helper to send new ticket details to admin and customer.
     */
    private function notifyAdminOfNewTicket(ServiceTicket $ticket)
    {
        try {
            $adminEmail = env('SERVICE_EMAIL', env('ADMIN_EMAIL', 'sales@cancard.com'));
            $otherEmail = env('OTHER_EMAIL', 'gmodak@cancard.com');
            
            // Notify Service Team
            Mail::mailer('service')->to($adminEmail)->send(new ServiceTicketInternalNotificationMail($ticket));
            Mail::mailer('service')->to($otherEmail)->send(new ServiceTicketInternalNotificationMail($ticket));

            // Notify Customer
            if (!empty($ticket->email)) {
                Mail::mailer('service')->to($ticket->email)->send(new ServiceTicketCustomerNotificationMail($ticket));
            }
        } catch (\Exception $e) {
            \Log::error('Failed to notify for new ticket ' . $ticket->ticket_number . ': ' . $e->getMessage());
        }
    }

    /**
     * AJAX handler for Dropzone file uploads.
     */
    public function uploadAttachment(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:jpeg,png,jpg,gif,webp,svg,mp4,mov,avi,pdf,zip,doc,docx|max:30720',
        ]);

        $filePath = $request->file('file')->store('uploads/service_tickets', 'public');

        return response()->json([
            'status' => 'success',
            'file_path' => $filePath,
        ]);
    }
}
