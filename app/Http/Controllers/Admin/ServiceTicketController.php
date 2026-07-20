<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceTicket;
use App\Models\ServiceTicketResponse;
use App\Mail\ServiceTicketRepliedMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class ServiceTicketController extends Controller
{
    /**
     * Display a listing of service tickets for the administrator.
     */
    public function index(Request $request)
    {
        $query = ServiceTicket::query();

        // Filter by status if provided
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        // Search term filter
        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('ticket_number', 'LIKE', "%{$search}%")
                  ->orWhere('contact_name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('subject', 'LIKE', "%{$search}%");
            });
        }

        $tickets = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();

        return view('admin.service_tickets.index', compact('tickets'));
    }

    /**
     * Display the specified service ticket details and responses.
     */
    public function show($id)
    {
        $ticket = ServiceTicket::with('responses')->findOrFail($id);
        return view('admin.service_tickets.show', compact('ticket'));
    }

    /**
     * Post a reply to the support ticket.
     */
    public function reply(Request $request, $id)
    {
        $admin = Auth::guard('admin')->user();
        $ticket = ServiceTicket::findOrFail($id);

        $request->validate([
            'message' => 'required|string',
            'file_attachment' => 'nullable|array',
            'file_attachment.*' => 'nullable',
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
            'sender_type' => 'admin',
            'sender_id' => $admin->id,
            'sender_name' => $admin->name,
            'message' => $request->message,
            'file_path' => !empty($filePaths) ? $filePaths : null,
        ]);

        // Automatically change status to Pending Customer when admin replies
        $ticket->update(['status' => 'Pending Customer']);

        // Notify Customer of Admin's Reply
        try {
            // Mail::to($ticket->email)->send(new ServiceTicketRepliedMail($ticket, $response, $ticket->contact_name, false));
            Mail::mailer('service')
                ->to($ticket->email)
                ->send(
                    new ServiceTicketRepliedMail(
                        $ticket,
                        $response,
                        $ticket->contact_name,
                        false
                    )
                );
        } catch (\Exception $e) {
            \Log::error('Failed to send service reply email to customer: ' . $e->getMessage());
        }

        return back()->with('success', 'Reply posted successfully.');
    }

    /**
     * Update the ticket status directly.
     */
    public function updateStatus(Request $request, $id)
    {
        $ticket = ServiceTicket::findOrFail($id);

        $request->validate([
            'status' => 'required|string|in:Open,In Progress,Pending Customer,Resolved,Closed',
        ]);

        $oldStatus = $ticket->status;
        $ticket->update(['status' => $request->status]);

        // Post a system comment indicating status change
        $admin = Auth::guard('admin')->user();
        ServiceTicketResponse::create([
            'service_ticket_id' => $ticket->id,
            'sender_type' => 'admin',
            'sender_id' => $admin->id,
            'sender_name' => $admin->name,
            'message' => "=== Status changed from '{$oldStatus}' to '{$request->status}' ===",
        ]);

        return back()->with('success', 'Ticket status updated to ' . $request->status . '.');
    }

    /**
     * AJAX handler for Admin Dropzone file uploads.
     */
    public function uploadAttachment(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:jpeg,png,jpg,gif,webp,svg,mp4,mov,avi,pdf,zip,doc,docx|max:5120',
        ]);

        $filePath = $request->file('file')->store('uploads/service_tickets', 'public');

        return response()->json([
            'status' => 'success',
            'file_path' => $filePath,
        ]);
    }
}
