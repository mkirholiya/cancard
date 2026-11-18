@extends('admin.adminmaster')

@section('admincontent')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">Notifications</h4>
                <div class="page-title-right d-flex flex-wrap align-items-center gap-2">
                    @php
                        $_unread = auth('admin')->user()->unreadNotifications()->count();
                    @endphp
                    @if ($_unread > 0)
                        <form method="post" action="{{ route('admin.notifications.mark-all-read') }}" class="d-inline mb-0">
                            @csrf
                            <button type="submit" class="btn btn-outline-primary btn-sm">
                                <i class="icon-mdi-email-open-outline me-1"></i> Mark all read
                            </button>
                        </form>
                    @endif
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-light btn-sm">
                        <i class="icon-mdi-arrow-left me-1"></i> Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 100px;">Status</th>
                                    <th>Notification</th>
                                    <th style="width: 160px;">When</th>
                                    <th style="width: 100px;" class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($notifications as $n)
                                    @php
                                        $d = $n->data ?? [];
                                        $type = $d['type'] ?? '';
                                        $title = $d['title'] ?? (($type === 'brochure_request') ? ('Brochure Request' . (!empty($d['product_name']) ? ': ' . $d['product_name'] : '')) : 'Notification');
                                        $body = $d['body'] ?? ($d['message'] ?? '');
                                        $isUnread = $n->read_at === null;
                                        $icon = 'icon-mdi-bell-outline';
                                        if ($type === 'customer_registered') {
                                            $icon = 'icon-mdi-account-plus-outline';
                                        } elseif ($type === 'quote_submitted') {
                                            $icon = 'icon-mdi-file-document-outline';
                                        } elseif ($type === 'brochure_request') {
                                            $icon = 'icon-mdi-file-pdf-box';
                                        } elseif ($type === 'credit_approval_request') {
                                            $icon = 'icon-mdi-shield-check-outline';
                                        } elseif ($type === 'service_ticket_created' || $type === 'service_ticket' || str_contains(strtolower($title), 'service ticket')) {
                                            $icon = 'icon-mdi-tools';
                                        }
                                    @endphp
                                    <tr class="{{ $isUnread ? 'table-light' : '' }}">
                                        <td>
                                            @if ($isUnread)
                                                <span class="badge badge-soft-primary font-size-11">Unread</span>
                                            @else
                                                <span class="badge badge-soft-secondary font-size-11">Read</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-start gap-2">
                                                <span class="text-primary mt-1"><i class="mdi {{ $icon }} font-size-18"></i></span>
                                                <div>
                                                    <div class="fw-semibold small">{{ $title }}</div>
                                                    @if ($body !== '')
                                                        <div class="text-muted small mt-1">{{ \Illuminate\Support\Str::limit($body, 200) }}</div>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-muted small">
                                            {{ $n->created_at ? $n->created_at->format('M j, Y g:i A') : '—' }}
                                            <div class="text-muted" style="font-size: 0.75rem;">{{ $n->created_at ? $n->created_at->diffForHumans() : '' }}</div>
                                        </td>
                                        <td class="text-end">
                                            <div class="d-flex gap-1 justify-content-end">
                                                <a href="{{ route('admin.notifications.read', ['id' => $n->id]) }}" class="btn btn-sm btn-primary" title="Mark as read">
                                                    <i class="icon-eye"></i>
                                                </a>
                                                @can('admin.notifications.delete')
                                                    <form method="POST" action="{{ route('admin.notifications.destroy', ['id' => $n->id]) }}" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this notification?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger" title="Delete notification">
                                                            <i class="icon-trash-alt"></i>
                                                        </button>
                                                    </form>
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-5">
                                            <i class="icon-mdi-bell-off-outline d-block mb-2 font-size-24"></i>
                                            No notifications yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if ($notifications->hasPages())
                        <div class="mt-3 d-flex justify-content-end">
                            {!! $notifications->appends(request()->query())->onEachSide(2)->links('pagination::bootstrap-custom', ['rounded' => true]) !!}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
