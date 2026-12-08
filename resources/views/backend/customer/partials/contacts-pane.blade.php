{{--
    Customer Contacts pane (records from `customer_contacts`).

    @param \Illuminate\Support\Collection  $contacts         CustomerContact models
    @param \App\Models\User                $customerdetails
    @param bool                            $editable         Show add / edit / delete / sync actions
--}}
@php
    $editable = $editable ?? false;
    $contacts = $contacts ?? collect();
@endphp

<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 pb-3 border-bottom">
    <div>
        <h6 class="mb-0 fw-bold" style="color:#0f172a;">Contacts ({{ $contacts->count() }})</h6>
        <small class="text-muted">
            @if($editable)
                Add contacts manually or sync them from Spire.
            @else
                Contacts added manually or synced from Spire.
            @endif
        </small>
    </div>
    @if($editable)
        <div class="d-flex flex-wrap gap-2">
            <button type="button" class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1 btn-open-contact-modal">
                <i class="icon-mdi-plus font-size-14"></i>
                <span>Add Contact</span>
            </button>
            @if(!empty($customerdetails->customerno))
                <button type="button"
                        class="btn btn-sm btn-info d-inline-flex align-items-center gap-1 btn-sync-customer-spire-contacts"
                        data-url="{{ route('admin.customer.sync.spire.contacts', $customerdetails->id) }}"
                        data-hash="#pane-contacts">
                    <i class="icon-mdi-refresh font-size-14"></i>
                    <span>Sync from Spire</span>
                </button>
            @endif
        </div>
    @endif
</div>

@if($contacts->isEmpty())
    <div class="text-center text-muted py-5">
        <i class="icon-mdi-account-group-outline font-size-18 d-block mb-2"></i>
        No contacts found for this customer.
        @if($editable)
            <div class="small mt-1">Click <strong>Add Contact</strong>{{ !empty($customerdetails->customerno) ? ' or Sync from Spire' : '' }} above.</div>
        @endif
    </div>
@else
    <div class="table-responsive border rounded-3">
        <table class="table table-sm align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Name</th>
                    <th>Contact Type</th>
                    <th>Phone</th>
                    <th>Cellphone</th>
                    <th>Fax</th>
                    <th>Email</th>
                    <th>Address</th>
                    @if($editable)
                        <th class="text-end">Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach($contacts as $contact)
                    @php
                        $contactPayload = [
                            'name'         => $contact->name,
                            'contact_type' => $contact->contact_type,
                            'address_type' => $contact->address_type ?: 'billing',
                            'ship_id'      => $contact->ship_id,
                            'phone'        => $contact->phone,
                            'cell'         => $contact->cell,
                            'fax'          => $contact->fax,
                            'email'        => $contact->email,
                        ];
                    @endphp
                    <tr>
                        <td class="fw-semibold">
                            <div>{{ $contact->name ?: '—' }}</div>
                            @if($contact->isFromSpire())
                                <span class="badge badge-soft-info" style="font-size:.68rem;">Spire</span>
                            @else
                                <span class="badge badge-soft-secondary" style="font-size:.68rem;">Manual</span>
                            @endif
                        </td>
                        <td>
                            @if($contact->contact_type)
                                <span class="badge bg-light text-dark border">{{ $contact->contact_type }}</span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>{{ $contact->phone ?: '—' }}</td>
                        <td>{{ $contact->cell ?: '—' }}</td>
                        <td>{{ $contact->fax ?: '—' }}</td>
                        <td>
                            @if($contact->email)
                                <a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            @if($contact->address_type === 'shipping')
                                <span class="badge badge-soft-success">Shipping</span>
                            @else
                                <span class="badge badge-soft-primary">Billing</span>
                            @endif
                        </td>
                        @if($editable)
                            <td class="text-end text-nowrap">
                                @if(!$contact->isFromSpire())
                                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2 btn-edit-contact"
                                            data-contact='@json($contactPayload)'
                                            data-update-url="{{ route('admin.customer.contacts.update', [$customerdetails->id, $contact->id]) }}"
                                            title="Edit Contact">
                                        <i class="icon-pencil-alt"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 btn-delete-contact"
                                            data-url="{{ route('admin.customer.contacts.destroy', [$customerdetails->id, $contact->id]) }}"
                                            title="Delete Contact">
                                        <i class="icon-mdi-delete-outline"></i>
                                    </button>
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
