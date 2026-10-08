<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\ServiceTicket;
use App\Models\ServiceTicketResponse;
use App\Mail\ServiceTicketRepliedMail;
use App\Mail\ServiceTicketAssignedMail;
use App\Notifications\ServiceTicketRepliedNotification;
use App\Notifications\ServiceTicketAssignedNotification;
use App\Http\Requests\ServicePortal\TicketReplyRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;

class ServiceTicketController extends Controller
{
    /**
     * Display a listing of service tickets for the administrator.
     */
    public function index(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        $isSuperAdmin = $admin ? $admin->hasRole('superadmin') : false;

        if ($request->ajax()) {
            $query = ServiceTicket::with('assignedAdmin');

            if (!$isSuperAdmin) {
                $query->where('assigned_to', $admin->id);
            } else {
                if ($request->filled('assigned_to')) {
                    if ($request->assigned_to === 'unassigned') {
                        $query->whereNull('assigned_to');
                    } else {
                        $query->where('assigned_to', $request->assigned_to);
                    }
                }
            }

            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            if ($request->has('search') && !empty($request->search['value'])) {
                $search = $request->search['value'];
                $query->where(function($q) use ($search) {
                    $q->where('ticket_number', 'LIKE', "%{$search}%")
                      ->orWhere('contact_name', 'LIKE', "%{$search}%")
                      ->orWhere('email', 'LIKE', "%{$search}%")
                      ->orWhere('company_name', 'LIKE', "%{$search}%")
                      ->orWhere('product_name', 'LIKE', "%{$search}%")
                      ->orWhere('serial_number', 'LIKE', "%{$search}%")
                      ->orWhere('subject', 'LIKE', "%{$search}%");
                });
            }

            $recordsTotal = ServiceTicket::when(!$isSuperAdmin, function($q) use ($admin) {
                $q->where('assigned_to', $admin->id);
            })->count();

            $recordsFiltered = (clone $query)->count();

            $columns = [
                0 => 'ticket_number',
                1 => 'contact_name',
                2 => 'email',
                3 => 'company_name',
                4 => 'product_name',
                5 => 'serial_number',
                6 => 'subject',
                7 => 'created_at',
                8 => 'status',
                9 => 'assigned_to',
            ];

            if ($request->has('order') && isset($columns[$request->order[0]['column']])) {
                $orderColumn = $columns[$request->order[0]['column']];
                $orderDir = $request->order[0]['dir'] ?? 'desc';
                $query->orderBy($orderColumn, $orderDir);
            } else {
                $query->orderBy('created_at', 'desc');
            }

            $start = $request->input('start', 0);
            $length = $request->input('length', 10);

            $tickets = $query->skip($start)->take($length)->get();

            $data = $tickets->map(function ($ticket) {
                $badgeClass = 'bg-secondary';
                if ($ticket->status === 'Open') $badgeClass = 'bg-primary';
                elseif ($ticket->status === 'In Progress') $badgeClass = 'bg-warning text-dark';
                elseif ($ticket->status === 'Pending') $badgeClass = 'bg-danger';
                elseif ($ticket->status === 'Resolved') $badgeClass = 'bg-success';
                elseif ($ticket->status === 'Closed') $badgeClass = 'bg-secondary';

                $assignedHtml = $ticket->assignedAdmin
                    ? '<span class="badge bg-info text-dark font-size-11"><i class="icon-mdi-account-check me-1"></i> '.e($ticket->assignedAdmin->name).'</span>'
                    : '<span class="badge bg-light text-muted font-size-11 border">Unassigned</span>';

                return [
                    'ticket_number' => '<a href="'.route('admin.service-tickets.show', $ticket->id).'" class="fw-bold text-primary text-nowrap">'.e($ticket->ticket_number).'</a>',
                    'contact_name'  => e($ticket->contact_name),
                    'email'         => '<a href="mailto:'.e($ticket->email).'" class="text-body">'.e($ticket->email).'</a>',
                    'company_name'  => e($ticket->company_name ?: '-'),
                    'product_name'  => '<div class="text-truncate" style="max-width: 180px;" title="'.e($ticket->product_name).'">'.e(\Illuminate\Support\Str::limit($ticket->product_name, 30)).'</div>',
                    'serial_number' => '<span class="font-monospace text-muted text-nowrap">'.e($ticket->serial_number).'</span>',
                    'subject'       => '<div class="text-truncate" style="max-width: 200px;" title="'.e($ticket->subject).'">'.e(\Illuminate\Support\Str::limit($ticket->subject, 35)).'</div>',
                    'created_at'    => '<span class="text-nowrap">'.$ticket->created_at->format('Y-m-d H:i').'</span>',
                    'status'        => '<span class="badge '.$badgeClass.' font-size-11 text-nowrap">'.e($ticket->status).'</span>',
                    'assigned_to'   => $assignedHtml,
                    'actions'       => '<a href="'.route('admin.service-tickets.show', $ticket->id).'" class="btn btn-primary btn-sm px-3 text-nowrap waves-effect waves-light"><i class="icon-mdi-eye me-1"></i>View</a>',
                ];
            });

            return response()->json([
                'draw'            => intval($request->input('draw')),
                'recordsTotal'    => $recordsTotal,
                'recordsFiltered' => $recordsFiltered,
                'data'            => $data,
            ]);
        }

        // Calculate status counts for metrics / filters
        $baseQuery = ServiceTicket::query();
        if (!$isSuperAdmin) {
            $baseQuery->where('assigned_to', $admin->id);
        }

        $counts = [
            'total'      => (clone $baseQuery)->count(),
            'open'       => (clone $baseQuery)->where('status', 'Open')->count(),
            'inprogress' => (clone $baseQuery)->where('status', 'In Progress')->count(),
            'pending'    => (clone $baseQuery)->where('status', 'Pending')->count(),
            'resolved'   => (clone $baseQuery)->where('status', 'Resolved')->count(),
            'closed'     => (clone $baseQuery)->where('status', 'Closed')->count(),
        ];

        // Get sub-admins/admins for assignment dropdown if super admin
        $subAdmins = $isSuperAdmin ? Admin::where('status', 'Active')->orderBy('name', 'asc')->get() : collect();

        return view('admin.service_tickets.index', compact('isSuperAdmin', 'subAdmins', 'counts'));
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
                $ticket->assignedAdmin->notify(new ServiceTicketAssignedNotification($ticket, $ticket->assignedAdmin));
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
    public function reply(TicketReplyRequest $request, $id)
    {
        $admin = Auth::guard('admin')->user();
        $ticket = ServiceTicket::findOrFail($id);

        $isSuperAdmin = $admin ? $admin->hasRole('superadmin') : false;
        if (!$isSuperAdmin && $ticket->assigned_to !== $admin->id) {
            abort(403, 'Unauthorized access. This service ticket is not assigned to you.');
        }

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

        // Automatically change status to Pending when admin replies
        $ticket->update(['status' => 'Pending']);

        // Notify Customer of Admin's Reply
        try {
            Notification::route('mail', $ticket->email)->notify(
                new ServiceTicketRepliedNotification(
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
            'status' => 'required|string|in:Open,In Progress,Pending,Resolved,Closed',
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
