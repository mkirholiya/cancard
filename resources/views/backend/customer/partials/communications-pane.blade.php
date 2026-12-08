{{--
    Communications / Notes pane (records from `customer_communications`).

    @param string                          $type            'communication' | 'note'
    @param \Illuminate\Support\Collection  $records         CustomerCommunication models of $type
    @param \App\Models\User                $customerdetails
    @param bool                            $editable        Show add / edit / delete / sync actions
--}}
@php
    $isNote      = $type === \App\Models\CustomerCommunication::TYPE_NOTE;
    $label       = $isNote ? 'Note' : 'Communication';
    $labelPlural = $isNote ? 'Notes' : 'Communications';
    $icon        = $isNote ? 'icon-mdi-file-document-outline' : 'icon-mdi-email-outline';
    $paneHash    = $isNote ? '#pane-notes' : '#pane-communications';
    $editable    = $editable ?? false;
    $metaLabels  = [
        'due_date'       => 'Due date',
        'completed_date' => 'Completed',
        'attention'      => 'Attention',
        'display_type'   => 'Display type',
        'group_type'     => 'Group type',
        'qty'            => 'Quantity',
        'assigned_to'    => 'Assigned to',
    ];
@endphp

{{-- Toolbar --}}
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 pb-3 border-bottom">
    <div>
        <h6 class="mb-0 fw-bold" style="color:#0f172a;">Customer {{ $labelPlural }} ({{ $records->count() }})</h6>
        <small class="text-muted">
            @if($editable)
                Add {{ strtolower($labelPlural) }} manually or sync them from Spire.
            @else
                {{ $labelPlural }} added manually or synced from Spire.
            @endif
        </small>
    </div>
    @if($editable)
        <div class="d-flex flex-wrap gap-2">
            <button type="button" class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1 btn-open-communication-modal"
                    data-type="{{ $type }}">
                <i class="icon-mdi-plus font-size-14"></i>
                <span>Add {{ $label }}</span>
            </button>
            @if(!empty($customerdetails->customerno))
                <button type="button"
                        class="btn btn-sm btn-info d-inline-flex align-items-center gap-1 btn-sync-customer-spire-communications"
                        data-url="{{ route('admin.customer.sync.spire.communications', $customerdetails->id) }}"
                        data-hash="{{ $paneHash }}">
                    <i class="icon-mdi-refresh font-size-14"></i>
                    <span>Sync from Spire</span>
                </button>
            @endif
        </div>
    @endif
</div>

@if($records->isEmpty())
    <div class="text-center text-muted py-5">
        <i class="{{ $icon }} font-size-18 d-block mb-2"></i>
        No {{ strtolower($labelPlural) }} found for this customer.
        @if($editable)
            <div class="small mt-1">Click <strong>Add {{ $label }}</strong>{{ !empty($customerdetails->customerno) ? ' or Sync from Spire' : '' }} above.</div>
        @endif
    </div>
@else
    <div class="row g-3">
        {{-- List --}}
        <div class="col-lg-4">
            <div class="list-group" role="list" style="max-height: 36rem; overflow-y: auto;">
                @foreach($records as $index => $record)
                    @php
                        $firstTo = $record->recipients['to'][0] ?? null;
                        $toLabel = is_array($firstTo) ? ($firstTo['name'] ?? $firstTo['email'] ?? '') : '';
                    @endphp
                    <button type="button"
                            class="list-group-item list-group-item-action text-start comm-select{{ $index === 0 ? ' active' : '' }}"
                            data-group="{{ $type }}"
                            data-target="#{{ $type }}-detail-{{ $record->id }}"
                            aria-controls="{{ $type }}-detail-{{ $record->id }}"
                            aria-selected="{{ $index === 0 ? 'true' : 'false' }}">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <strong class="text-truncate">{{ $record->subject ?: '(No subject)' }}</strong>
                            <small class="text-nowrap">{{ $record->communicated_at ? $record->communicated_at->format('M j') : '' }}</small>
                        </div>
                        <div class="small text-truncate">
                            {{ $record->isFromSpire() ? 'Spire' : 'Manual' }}
                            @if($toLabel) &middot; {{ $toLabel }} @endif
                        </div>
                        <div class="small mt-1">{{ \Illuminate\Support\Str::limit(preg_replace('/\s+/', ' ', (string) $record->body), 90) }}</div>
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Detail --}}
        <div class="col-lg-8">
            <div class="border rounded p-3 p-md-4 h-100">
                @foreach($records as $index => $record)
                    @php
                        $recipients = array_filter([
                            'To'  => $record->recipients['to'] ?? [],
                            'CC'  => $record->recipients['cc'] ?? [],
                            'BCC' => $record->recipients['bcc'] ?? [],
                        ]);
                        $meta = array_filter((array) ($record->meta ?? []), fn ($value) => $value !== null && $value !== '');
                        $editPayload = [
                            'type'            => $record->type,
                            'subject'         => $record->subject,
                            'body'            => $record->body,
                            'recipient_to'    => collect($record->recipients['to'] ?? [])->pluck('email')->filter()->implode(', '),
                            'communicated_at' => $record->communicated_at ? $record->communicated_at->format('Y-m-d\TH:i') : '',
                            'due_date'        => $record->meta['due_date'] ?? '',
                        ];
                    @endphp
                    <article class="comm-detail{{ $index === 0 ? '' : ' d-none' }}"
                             id="{{ $type }}-detail-{{ $record->id }}"
                             data-group="{{ $type }}">
                        <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                            <div class="min-w-0">
                                <div class="d-flex flex-wrap gap-1 mb-1">
                                    <span class="badge badge-soft-primary">{{ strtoupper($label) }}</span>
                                    @if($record->isFromSpire())
                                        <span class="badge badge-soft-info">Spire</span>
                                    @else
                                        <span class="badge badge-soft-secondary">Manual</span>
                                    @endif
                                </div>
                                <h5 class="mb-1" style="color:#0f172a;">{{ $record->subject ?: '(No subject)' }}</h5>
                                @if($record->communicated_at)
                                    <div class="small text-muted">{{ $record->communicated_at->format('M j, Y g:i A') }}</div>
                                @endif
                            </div>
                            @if($editable && !$record->isFromSpire())
                                <div class="d-inline-flex gap-1 flex-shrink-0">
                                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2 btn-edit-communication"
                                            data-record='@json($editPayload)'
                                            data-update-url="{{ route('admin.customer.communications.update', [$customerdetails->id, $record->id]) }}"
                                            title="Edit {{ $label }}">
                                        <i class="icon-pencil-alt"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 btn-delete-communication"
                                            data-url="{{ route('admin.customer.communications.destroy', [$customerdetails->id, $record->id]) }}"
                                            data-label="{{ $label }}"
                                            data-hash="{{ $paneHash }}"
                                            title="Delete {{ $label }}">
                                        <i class="icon-mdi-delete-outline"></i>
                                    </button>
                                </div>
                            @endif
                        </div>

                        @if($recipients || $record->sent_by || $record->email_id)
                            <dl class="row small border-top border-bottom py-3 mb-3">
                                @foreach($recipients as $recipientLabel => $people)
                                    <dt class="col-sm-2 text-muted">{{ $recipientLabel }}</dt>
                                    <dd class="col-sm-10 mb-2">
                                        @foreach($people as $person)
                                            <span class="d-block">
                                                @if(!empty($person['name'])){{ $person['name'] }} @endif
                                                {{ $person['email'] ?? '' }}
                                            </span>
                                        @endforeach
                                    </dd>
                                @endforeach
                                @if($record->sent_by)
                                    <dt class="col-sm-2 text-muted">{{ $isNote ? 'Created by' : 'Sent by' }}</dt>
                                    <dd class="col-sm-10 mb-2">{{ $record->sent_by }}</dd>
                                @endif
                                @if($record->email_id)
                                    <dt class="col-sm-2 text-muted">Email ID</dt>
                                    <dd class="col-sm-10 mb-0">{{ $record->email_id }}</dd>
                                @endif
                            </dl>
                        @endif

                        <div style="white-space: pre-wrap; overflow-wrap: anywhere;">{{ $record->body }}</div>

                        @if($meta)
                            <dl class="row small border-top mt-3 pt-3 mb-0">
                                @foreach($metaLabels as $metaKey => $metaLabel)
                                    @if(!empty($meta[$metaKey]))
                                        <dt class="col-sm-3 text-muted">{{ $metaLabel }}</dt>
                                        <dd class="col-sm-9">{{ $meta[$metaKey] }}</dd>
                                    @endif
                                @endforeach
                            </dl>
                        @endif
                    </article>
                @endforeach
            </div>
        </div>
    </div>
@endif
