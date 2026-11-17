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
use App\Exports\ServiceTicketsExport;
use Maatwebsite\Excel\Facades\Excel;

class ServiceTicketController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:admin.service-tickets.index')->only(['index']);
        $this->middleware('permission:admin.service-tickets.export|admin.service-tickets.index')->only(['export']);
        $this->middleware('permission:admin.service-tickets.show|admin.service-tickets.index')->only(['show']);
        $this->middleware('permission:admin.service-tickets.create')->only(['store']);
        $this->middleware('permission:admin.service-tickets.edit')->only(['edit', 'update']);
        $this->middleware('permission:admin.service-tickets.reply')->only(['reply']);
        $this->middleware('permission:admin.service-tickets.status')->only(['updateStatus']);
        $this->middleware('permission:admin.service-tickets.assign')->only(['assignTicket']);
        $this->middleware('permission:admin.service-tickets.upload-attachment|admin.service-tickets.create|admin.service-tickets.reply')->only(['uploadAttachment']);
    }

    /**
     * Display a listing of service tickets for the administrator.
     */
    public function index(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        $isSuperAdmin = $admin ? $admin->canManageAllServiceTickets() : false;

        if ($request->ajax()) {
            $query = ServiceTicket::with(['assignedAdmin', 'user']);

            if (!$isSuperAdmin) {
                $query->where('assigned_to', $admin ? $admin->id : 0);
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
                      ->orWhere('reference_no', 'LIKE', "%{$search}%")
                      ->orWhere('customer_no', 'LIKE', "%{$search}%")
                      ->orWhere('tracking_no', 'LIKE', "%{$search}%")
                      ->orWhere('tracking_company', 'LIKE', "%{$search}%")
                      ->orWhere('created_by', 'LIKE', "%{$search}%")
                      ->orWhere('contact_name', 'LIKE', "%{$search}%")
                      ->orWhere('email', 'LIKE', "%{$search}%")
                      ->orWhere('company_name', 'LIKE', "%{$search}%")
                      ->orWhere('product_name', 'LIKE', "%{$search}%")
                      ->orWhere('serial_number', 'LIKE', "%{$search}%")
                      ->orWhere('po_no', 'LIKE', "%{$search}%")
                      ->orWhere('work_order_no', 'LIKE', "%{$search}%")
                      ->orWhere('case_no', 'LIKE', "%{$search}%")
                      ->orWhere('location', 'LIKE', "%{$search}%")
                      ->orWhere('ship_to', 'LIKE', "%{$search}%")
                      ->orWhere('subject', 'LIKE', "%{$search}%");
                });
            }

            $recordsTotal = ServiceTicket::when(!$isSuperAdmin, function($q) use ($admin) {
                $q->where('assigned_to', $admin ? $admin->id : 0);
            })->count();

            $recordsFiltered = (clone $query)->count();

            $columns = [
                0  => 'ticket_number',
                1  => 'age',
                2  => 'reference_no',
                3  => 'created_by',
                4  => 'contact_name',
                5  => 'email',
                6  => 'company_name',
                7  => 'product_name',
                8  => 'serial_number',
                9  => 'po_no',
                10 => 'location',
                11 => 'ship_to',
                12 => 'work_order_no',
                13 => 'case_no',
                14 => 'subject',
                15 => 'created_at',
                16 => 'status',
                17 => 'assigned_to',
            ];

            if ($request->has('order') && isset($columns[$request->order[0]['column']])) {
                $orderColumn = $columns[$request->order[0]['column']];
                $orderDir = $request->order[0]['dir'] ?? 'desc';
                if ($orderColumn === 'age') {
                    // Smallest age first (asc) corresponds to newest created_at (desc)
                    $query->orderBy('created_at', $orderDir === 'asc' ? 'desc' : 'asc');
                } else {
                    $query->orderBy($orderColumn, $orderDir);
                }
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

                $createdBy = $ticket->created_by ?: (optional($ticket->user)->name ?: $ticket->contact_name);
                $location = $ticket->location ?: $ticket->service_address;
                $shipTo = $ticket->ship_to ?: ($ticket->location ?: $ticket->service_address);
                $statusColors = [
                    'Open'        => '#2563eb',
                    'In Progress' => '#d97706',
                    'Pending'     => '#dc2626',
                    'Resolved'    => '#16a34a',
                    'Closed'      => '#64748b',
                ];
                $statusColor = $statusColors[$ticket->status] ?? '#64748b';
                $statusText = $ticket->status ?: 'Open';

                $ageHtml = $ticket->created_at
                    ? '<div class="d-inline-flex flex-column text-start" style="line-height: 1.25;" title="'.e($ticket->created_at->format('Y-m-d H:i')).'">'
                        . '<span class="fw-bold text-dark" style="font-size: 13px;">' . e($ticket->created_at->diffForHumans()) . '</span>'
                        . '<span class="fw-semibold" style="font-size: 11.5px; color: ' . $statusColor . '; margin-top: 2px;">' . e($statusText) . '</span>'
                        . '</div>'
                    : '-';

                return [
                    'ticket_number' => '<a href="'.route('admin.service-tickets.show', $ticket->id).'" class="fw-bold text-primary text-nowrap">'.e($ticket->ticket_number).'</a>',
                    'age'           => $ageHtml,
                    'reference_no'  => '<span class="text-nowrap font-monospace">'.e(($ticket->customer_no ?: $ticket->reference_no) ?: '-').'</span>',
                    'customer_no'   => '<span class="text-nowrap font-monospace">'.e(($ticket->customer_no ?: $ticket->reference_no) ?: '-').'</span>',
                    'created_by'    => '<span class="text-nowrap fw-medium">'.e($createdBy ?: '-').'</span>',
                    'contact_name'  => '<span class="text-nowrap fw-semibold text-dark">'.e($ticket->contact_name).'</span>',
                    'email'         => '<a href="mailto:'.e($ticket->email).'" class="text-body text-nowrap">'.e($ticket->email).'</a>',
                    'company_name'  => '<span class="text-nowrap">'.e($ticket->company_name ?: '-').'</span>',
                    'product_name'  => '<div class="text-truncate" style="max-width: 150px;" title="'.e($ticket->product_name).'">'.e(\Illuminate\Support\Str::limit($ticket->product_name, 25)).'</div>',
                    'serial_number' => '<span class="font-monospace text-muted text-nowrap">'.e($ticket->serial_number ?: '-').'</span>',
                    'po_no'         => '<span class="text-nowrap">'.e($ticket->po_no ?: '-').'</span>',
                    'location'      => '<div class="text-truncate" style="max-width: 150px;" title="'.e($location ?: '-').'">'.e(\Illuminate\Support\Str::limit($location ?: '-', 24)).'</div>',
                    'ship_to'       => '<div class="text-truncate" style="max-width: 150px;" title="'.e($shipTo ?: '-').'">'.e(\Illuminate\Support\Str::limit($shipTo ?: '-', 24)).'</div>',
                    'work_order_no' => '<span class="text-nowrap font-monospace">'.e($ticket->work_order_no ?: '-').'</span>',
                    'case_no'       => '<span class="text-nowrap font-monospace">'.e($ticket->case_no ?: '-').'</span>',
                    'subject'       => '<div class="text-truncate" style="max-width: 180px;" title="'.e($ticket->subject).'">'.e(\Illuminate\Support\Str::limit($ticket->subject, 30)).'</div>',
                    'created_at'    => '<span class="text-nowrap">'.$ticket->created_at->format('Y-m-d H:i').'</span>',
                    'status'        => '<span class="badge '.$badgeClass.' font-size-11 text-nowrap">'.e($ticket->status).'</span>',
                    'assigned_to'   => $assignedHtml,
                    'actions'       => '<div class="d-flex align-items-center justify-content-center gap-1"><a href="'.route('admin.service-tickets.show', $ticket->id).'" class="btn btn-primary btn-sm px-2 text-nowrap waves-effect waves-light"><i class="icon-mdi-eye me-1"></i>View</a><button type="button" class="btn btn-outline-secondary btn-sm px-2 text-nowrap waves-effect waves-light btn-edit-ticket" data-id="'.$ticket->id.'"><i class="icon-mdi-pencil me-1"></i>Edit</button></div>',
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
            $baseQuery->where('assigned_to', $admin ? $admin->id : 0);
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
        $allActiveAdmins = Admin::where('status', 'Active')->orderBy('name', 'asc')->get();

        return view('admin.service_tickets.index', compact('admin', 'isSuperAdmin', 'subAdmins', 'allActiveAdmins', 'counts'));
    }

    /**
     * Store a new service ticket created directly by an administrator.
     */
    public function store(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $request->validate([
            'created_by' => 'required|string|max:255',
            'customer_no' => 'nullable|string|max:100',
            'reference_no' => 'nullable|string|max:100',
            'contact_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'company_name' => 'nullable|string|max:255',
            'product_name' => 'required|string|max:255',
            'manufacture' => 'nullable|string|max:255',
            'serial_number' => 'nullable|string|max:255',
            'po_no' => 'nullable|string|max:100',
            'location' => 'required|string|max:1000',
            'ship_to' => 'nullable|string|max:1000',
            'tracking_no' => 'nullable|string|max:100',
            'tracking_company' => 'nullable|string|max:100',
            'work_order_no' => 'nullable|string|max:100',
            'case_no' => 'nullable|string|max:100',
            'subject' => 'required|string|max:255',
            'status' => 'required|string|in:Open,In Progress,Pending,Resolved,Closed',
            'assigned_to' => 'nullable|exists:admins,id',
            'description' => 'nullable|string|max:2000',
            'notify_customer' => 'nullable|boolean',
        ]);

        $year = date('Y');
        $count = ServiceTicket::where('ticket_number', 'like', 'TK-' . $year . '%')->count();
        $sequence = str_pad($count + 1, 4, '0', STR_PAD_LEFT);
        $ticketNumber = 'TK-' . $year . $sequence;
        while (ServiceTicket::where('ticket_number', $ticketNumber)->exists()) {
            $count++;
            $sequence = str_pad($count + 1, 4, '0', STR_PAD_LEFT);
            $ticketNumber = 'TK-' . $year . $sequence;
        }

        $customerNo = $request->customer_no ?: $request->reference_no;

        $ticket = ServiceTicket::create([
            'ticket_number' => $ticketNumber,
            'created_by' => $request->created_by,
            'reference_no' => $customerNo,
            'customer_no' => $customerNo,
            'contact_name' => $request->contact_name,
            'email' => $request->email,
            'phone' => $request->phone ?? '',
            'company_name' => $request->company_name ?? '',
            'service_address' => $request->location,
            'location' => $request->location,
            'ship_to' => $request->ship_to ?: null,
            'tracking_no' => $request->tracking_no,
            'tracking_company' => $request->tracking_company,
            'product_name' => $request->product_name,
            'manufacture' => $request->manufacture,
            'serial_number' => $request->serial_number ?? '',
            'po_no' => $request->po_no,
            'work_order_no' => $request->work_order_no,
            'case_no' => $request->case_no,
            'subject' => $request->subject,
            'description' => $request->description ?: ('Service ticket created by ' . $request->created_by),
            'status' => $request->status,
            'assigned_to' => $request->assigned_to ?: null,
        ]);

        if (!empty($request->description)) {
            ServiceTicketResponse::create([
                'service_ticket_id' => $ticket->id,
                'sender_type' => 'admin',
                'sender_id' => $admin ? $admin->id : null,
                'sender_name' => $admin ? $admin->name : $request->created_by,
                'message' => $request->description,
            ]);
        }

        if ($request->notify_customer) {
            try {
                Mail::mailer('service')->to($ticket->email)->send(new \App\Mail\ServiceTicketCustomerNotificationMail($ticket));
            } catch (\Exception $e) {
                \Log::error('Failed to send service ticket notification to customer: ' . $e->getMessage());
            }
        }

        if ($ticket->assigned_to) {
            $ticket->load('assignedAdmin');
            if ($ticket->assignedAdmin && !empty($ticket->assignedAdmin->email)) {
                try {
                    Mail::mailer('service')->to($ticket->assignedAdmin->email)->send(
                        new \App\Mail\ServiceTicketAssignedMail($ticket, $ticket->assignedAdmin)
                    );
                } catch (\Exception $e) {
                    \Log::error('Failed to send assignment notification to sub-admin on ticket create: ' . $e->getMessage());
                }
            }
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Service ticket ' . $ticket->ticket_number . ' created successfully!',
                'redirect_url' => route('admin.service-tickets.show', $ticket->id),
                'ticket_id' => $ticket->id,
            ]);
        }

        return redirect()->route('admin.service-tickets.show', $ticket->id)->with('success', 'Ticket created successfully!');
    }

    /**
     * Get service ticket details for the edit modal via AJAX.
     */
    public function edit($id)
    {
        $admin = Auth::guard('admin')->user();
        $ticket = ServiceTicket::with(['assignedAdmin'])->findOrFail($id);

        $isSuperAdmin = $admin ? $admin->canManageAllServiceTickets() : false;
        if (!$isSuperAdmin && $ticket->assigned_to !== $admin->id) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized access.'], 403);
        }

        return response()->json([
            'status' => 'success',
            'ticket' => [
                'id'               => $ticket->id,
                'ticket_number'    => $ticket->ticket_number,
                'created_by'       => $ticket->created_by ?: '',
                'customer_no'      => ($ticket->customer_no ?: $ticket->reference_no) ?: '',
                'contact_name'     => $ticket->contact_name ?: '',
                'email'            => $ticket->email ?: '',
                'phone'            => $ticket->phone ?: '',
                'company_name'     => $ticket->company_name ?: '',
                'product_name'     => $ticket->product_name ?: '',
                'manufacture'      => $ticket->manufacture ?: '',
                'serial_number'    => $ticket->serial_number ?: '',
                'po_no'            => $ticket->po_no ?: '',
                'location'         => ($ticket->location ?: $ticket->service_address) ?: '',
                'ship_to'          => $ticket->ship_to ?: '',
                'tracking_no'      => $ticket->tracking_no ?: '',
                'tracking_company' => $ticket->tracking_company ?: '',
                'work_order_no'    => $ticket->work_order_no ?: '',
                'case_no'          => $ticket->case_no ?: '',
                'subject'          => $ticket->subject ?: '',
                'status'           => $ticket->status ?: 'Open',
                'assigned_to'      => $ticket->assigned_to ? (string)$ticket->assigned_to : '',
            ]
        ]);
    }

    /**
     * Update the specified service ticket.
     */
    public function update(Request $request, $id)
    {
        $admin = Auth::guard('admin')->user();
        $ticket = ServiceTicket::findOrFail($id);

        $isSuperAdmin = $admin ? $admin->canManageAllServiceTickets() : false;
        if (!$isSuperAdmin && $ticket->assigned_to !== $admin->id) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized access.'], 403);
        }

        $request->validate([
            'created_by'       => 'required|string|max:255',
            'customer_no'      => 'nullable|string|max:100',
            'reference_no'     => 'nullable|string|max:100',
            'contact_name'     => 'required|string|max:255',
            'email'            => 'required|email|max:255',
            'phone'            => 'nullable|string|max:50',
            'company_name'     => 'nullable|string|max:255',
            'product_name'     => 'required|string|max:255',
            'manufacture'      => 'nullable|string|max:255',
            'serial_number'    => 'nullable|string|max:255',
            'po_no'            => 'nullable|string|max:100',
            'location'         => 'required|string|max:1000',
            'ship_to'          => 'nullable|string|max:1000',
            'tracking_no'      => 'nullable|string|max:100',
            'tracking_company' => 'nullable|string|max:100',
            'work_order_no'    => 'nullable|string|max:100',
            'case_no'          => 'nullable|string|max:100',
            'subject'          => 'required|string|max:255',
            'status'           => 'required|string|in:Open,In Progress,Pending,Resolved,Closed',
            'assigned_to'      => 'nullable|exists:admins,id',
        ]);

        $customerNo = $request->customer_no ?: $request->reference_no;
        $oldStatus = $ticket->status;
        $oldAssigned = $ticket->assigned_to;

        $ticket->update([
            'created_by'       => $request->created_by,
            'reference_no'     => $customerNo,
            'customer_no'      => $customerNo,
            'contact_name'     => $request->contact_name,
            'email'            => $request->email,
            'phone'            => $request->phone ?? '',
            'company_name'     => $request->company_name ?? '',
            'service_address'  => $request->location,
            'location'         => $request->location,
            'ship_to'          => $request->ship_to ?: null,
            'tracking_no'      => $request->tracking_no,
            'tracking_company' => $request->tracking_company,
            'product_name'     => $request->product_name,
            'manufacture'      => $request->manufacture,
            'serial_number'    => $request->serial_number ?? '',
            'po_no'            => $request->po_no,
            'work_order_no'    => $request->work_order_no,
            'case_no'          => $request->case_no,
            'subject'          => $request->subject,
            'status'           => $request->status,
            'assigned_to'      => $request->assigned_to ?: null,
        ]);

        // Post system response if status changed
        if ($oldStatus !== $request->status) {
            ServiceTicketResponse::create([
                'service_ticket_id' => $ticket->id,
                'sender_type'       => 'admin',
                'sender_id'         => $admin ? $admin->id : null,
                'sender_name'       => $admin ? $admin->name : 'System',
                'message'           => "=== Status changed from '{$oldStatus}' to '{$request->status}' ===",
            ]);
        }

        // Post system response & notify if assignment changed
        if ((string)$oldAssigned !== (string)($request->assigned_to ?: '')) {
            $ticket->load('assignedAdmin');
            $assignedName = $ticket->assignedAdmin ? $ticket->assignedAdmin->name : 'Unassigned';
            ServiceTicketResponse::create([
                'service_ticket_id' => $ticket->id,
                'sender_type'       => 'admin',
                'sender_id'         => $admin ? $admin->id : null,
                'sender_name'       => $admin ? $admin->name : 'System',
                'message'           => "=== Ticket assigned to: {$assignedName} ===",
            ]);

            if ($ticket->assignedAdmin && !empty($ticket->assignedAdmin->email)) {
                try {
                    Mail::mailer('service')->to($ticket->assignedAdmin->email)->send(
                        new \App\Mail\ServiceTicketAssignedMail($ticket, $ticket->assignedAdmin)
                    );
                } catch (\Exception $e) {
                    \Log::error('Failed to send assignment notification email: ' . $e->getMessage());
                }
            }
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status'  => 'success',
                'message' => 'Service ticket ' . $ticket->ticket_number . ' updated successfully!',
                'ticket'  => $ticket,
            ]);
        }

        return redirect()->route('admin.service-tickets.index')->with('success', 'Ticket updated successfully!');
    }

    /**
     * Export service tickets to XLSX using Maatwebsite Excel.
     */
    public function export(Request $request)
    {
        $fileName = 'Service_Tickets_' . date('Ymd_His') . '.xlsx';
        return Excel::download(new ServiceTicketsExport($request), $fileName, \Maatwebsite\Excel\Excel::XLSX);
    }

    /**
     * Display the specified service ticket details and responses.
     */
    public function show($id)
    {
        $admin = Auth::guard('admin')->user();
        $ticket = ServiceTicket::with(['responses', 'assignedAdmin'])->findOrFail($id);

        $isSuperAdmin = $admin ? $admin->canManageAllServiceTickets() : false;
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
        $isSuperAdmin = $admin ? $admin->canManageAllServiceTickets() : false;

        if (!$isSuperAdmin) {
            return response()->json(['status' => 'error', 'message' => 'Only Super Admin or Admin can assign service tickets.'], 403);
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
                Mail::mailer('service')->to($ticket->assignedAdmin->email)->send(
                    new \App\Mail\ServiceTicketAssignedMail($ticket, $ticket->assignedAdmin)
                );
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

        $isSuperAdmin = $admin ? $admin->canManageAllServiceTickets() : false;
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

        $isSuperAdmin = $admin ? $admin->canManageAllServiceTickets() : false;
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
