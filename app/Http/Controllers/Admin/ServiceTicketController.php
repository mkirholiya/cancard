<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\ServiceTicket;
use App\Models\ServiceTicketResponse;
use App\Mail\ServiceTicketRepliedMail;
use App\Mail\ServiceTicketAssignedMail;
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
        $admin = Auth::guard('admin')->user();
        $isSuperAdmin = $admin ? $admin->hasRole('superadmin') : false;

        $query = ServiceTicket::with('assignedAdmin');

        // Sub-admins see only tickets assigned to them
        if (!$isSuperAdmin) {
            $query->where('assigned_to', $admin->id);
        } else {
            // Super Admin optional filter by assigned sub-admin
            if ($request->has('assigned_to') && $request->assigned_to !== '') {
                if ($request->assigned_to === 'unassigned') {
                    $query->whereNull('assigned_to');
                } else {
                    $query->where('assigned_to', $request->assigned_to);
                }
            }
        }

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

        // Get sub-admins/admins for assignment dropdown if super admin
        $subAdmins = $isSuperAdmin ? Admin::where('status', 'Active')->orderBy('name', 'asc')->get() : collect();

        return view('admin.service_tickets.index', compact('tickets', 'isSuperAdmin', 'subAdmins'));
    }

    /**
     * Display the specified service ticket details and responses.
     */
    public function show($id)
    {
        $admin = Auth::guard('admin')->user();
        $ticket = ServiceTicket::with(['responses', 'assignedAdmin'])->findOrFail($id);

        $isSuperAdmin = $admin ? $admin->hasRole('superadmin') : false;
        if (!$isSuperAdmin && $ticket->assigned_to !== $admin->id) {
            abort(403, 'Unauthorized access. This service ticket is not assigned to you.');
        }

        $subAdmins = $isSuperAdmin ? Admin::where('status', 'Active')->orderBy('name', 'asc')->get() : collect();

        return view('admin.service_tickets.show', compact('ticket', 'isSuperAdmin', 'subAdmins'));
    }

    /**
     * Assign ticket to a sub-admin via AJAX (Super Admin only).
     */
    public function assignTicket(Request $request, $id)
    {
        $admin = Auth::guard('admin')->user();
        $isSuperAdmin = $admin ? $admin->hasRole('superadmin') : false;

        if (!$isSuperAdmin) {
            return response()->json(['status' => 'error', 'message' => 'Only Super Admin can assign service tickets.'], 403);
        }

        $request->validate([
            'assigned_to' => 'nullable|exists:admins,id',
        ]);

        $ticket = ServiceTicket::findOrFail($id);

        // Duplicate-assignment guard
        if ((string) $ticket->assigned_to === (string) $request->assigned_to && $request->assigned_to !== null) {
            $ticket->load('assignedAdmin');
            $alreadyName = $ticket->assignedAdmin ? $ticket->assignedAdmin->name : 'this sub-admin';
            return response()->json([
                'status'  => 'warning',
                'message' => 'Ticket already assigned to ' . $alreadyName . '.',
            ]);
        }

        $ticket->update(['assigned_to' => $request->assigned_to]);
        $ticket->load('assignedAdmin');

        $assignedName = $ticket->assignedAdmin ? $ticket->assignedAdmin->name : 'Unassigned';

        // Post a system comment indicating assignment change
        ServiceTicketResponse::create([
            'service_ticket_id' => $ticket->id,
            'sender_type'       => 'admin',
            'sender_id'         => $admin->id,
            'sender_name'       => $admin->name,
            'message'           => "=== Ticket assigned to: {$assignedName} ===",
        ]);

        // Notify Assigned Sub-Admin via Email
        if ($ticket->assignedAdmin && !empty($ticket->assignedAdmin->email)) {
            try {
                Mail::mailer('service')
                    ->to($ticket->assignedAdmin->email)
                    ->send(new ServiceTicketAssignedMail($ticket, $ticket->assignedAdmin));
            } catch (\Exception $e) {
                \Log::error('Failed to send assignment notification email to sub-admin (' . $ticket->assignedAdmin->email . '): ' . $e->getMessage());
            }
        }

        return response()->json([
            'status'        => 'success',
            'message'       => 'Ticket successfully assigned to ' . $assignedName . '.',
            'assigned_name' => $assignedName,
            'assigned_to'   => $ticket->assigned_to,
        ]);
    }


    /**
     * Post a reply to the support ticket.
     */
    public function reply(Request $request, $id)
    {
        $admin = Auth::guard('admin')->user();
        $ticket = ServiceTicket::findOrFail($id);

        $isSuperAdmin = $admin ? $admin->hasRole('superadmin') : false;
        if (!$isSuperAdmin && $ticket->assigned_to !== $admin->id) {
            abort(403, 'Unauthorized access. This service ticket is not assigned to you.');
        }

        $request->validate([
            'message' => 'required|string',
            'file_attachment' => 'nullable|array',
            'file_attachment.*' => 'nullable|file|max:30720',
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
        $admin = Auth::guard('admin')->user();
        $ticket = ServiceTicket::findOrFail($id);

        $isSuperAdmin = $admin ? $admin->hasRole('superadmin') : false;
        if (!$isSuperAdmin && $ticket->assigned_to !== $admin->id) {
            abort(403, 'Unauthorized access. This service ticket is not assigned to you.');
        }

        $request->validate([
            'status' => 'required|string|in:Open,In Progress,Pending Customer,Resolved,Closed',
        ]);

        $oldStatus = $ticket->status;
        $ticket->update(['status' => $request->status]);

        // Post a system comment indicating status change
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
            'file' => 'required|file|mimes:jpeg,png,jpg,gif,webp,svg,mp4,mov,avi,pdf,zip,doc,docx|max:30720',
        ]);

        $filePath = $request->file('file')->store('uploads/service_tickets', 'public');

        return response()->json([
            'status' => 'success',
            'file_path' => $filePath,
        ]);
    }
}
