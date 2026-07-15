@extends('admin.adminmaster')

@section('title', 'Application settings')

@push('styles')
<style>
    /* Only here: Bootstrap makes <code> ~87.5% of parent; stacked styles made keys look microscopic */
    .settings-keys-table code {
        font-size: 1em;
    }
</style>
@endpush

@section('admincontent')
<div class="container-fluid">

    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
        <h4 class="mb-0 font-size-18">Application settings</h4>
        @can('admin.settings.create')
            <a href="javascript:void(0)"
               class="btn btn-primary"
               data-bs-toggle="modal"
               data-bs-target="#settingModal"
               id="setting-add-btn">
                Add setting
            </a>
        @endcan
    </div>

    <div class="row">
        <div class="col-lg-3 mb-4 mb-lg-0 d-flex">
            <div class="card w-100">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">Sections</h5>
                </div>
                <div class="card-body p-2">
                    <div class="nav flex-column nav-pills" id="settings-section-tabs" role="tablist" aria-orientation="vertical">
                        @foreach($settingsSections as $sectionId => $meta)
                            <button type="button"
                                    class="nav-link @if($loop->first) active @endif text-start mb-1"
                                    id="tab-{{ $sectionId }}"
                                    data-bs-toggle="pill"
                                    data-bs-target="#settings-pane-{{ $sectionId }}"
                                    data-section="{{ $sectionId }}"
                                    role="tab"
                                    aria-controls="settings-pane-{{ $sectionId }}"
                                    aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                                {{ $meta['title'] }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-9 d-flex">
            <div class="card w-100">
                <div class="card-body">
                    <div class="tab-content" id="settings-section-content">
                        @foreach($settingsSections as $sectionId => $meta)
                            <div class="tab-pane fade @if($loop->first) show active @endif"
                                 id="settings-pane-{{ $sectionId }}"
                                 role="tabpanel"
                                 aria-labelledby="tab-{{ $sectionId }}">
                                @php
                                    $sectionSettings = $settingsBySection[$sectionId] ?? collect();
                                @endphp
                                <div class="table-responsive">
                                    <table class="table mb-0 w-100 align-middle settings-keys-table">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Setting</th>
                                                {{-- <th style="min-width: 9rem;">Group</th> --}}
                                                <th data-priority="1" class="text-end" style="width: 130px;">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($sectionSettings as $setting)
                                                @php
                                                    $editPayload = [
                                                        'id' => $setting->id,
                                                        'key' => $setting->key,
                                                        'group_name' => $setting->group_name ?: 'general',
                                                        'value' => $setting->value,
                                                        'is_default' => (bool) $setting->is_default,
                                                    ];
                                                    $editJson = json_encode(
                                                        $editPayload,
                                                        JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE
                                                    );
                                                    $editPayloadB64 = $editJson !== false
                                                        ? base64_encode($editJson)
                                                        : base64_encode('{}');
                                                @endphp
                                                <tr data-setting-id="{{ (int) $setting->id }}">
                                                    <td class="align-middle {{ $loop->last ? 'border-0' : '' }}">
                                                        <code>{{ $setting->key }}</code>
                                                        <p class="mb-0 setting-value">
                                                            {{ $setting->value ?? '—' }}
                                                        </p>
                                                    </td>
                                                    {{-- <td class="align-middle">{{ Str::title(str_replace('_', ' ', $setting->group_name)) }}</td> --}}

                                                    <td class="align-middle text-end text-nowrap {{ $loop->last ? 'border-0' : '' }}" data-priority="1">
                                                        @can('admin.settings.edit')
                                                            <button type="button"
                                                                    class="btn btn-sm btn-success setting-edit-btn me-1"
                                                                    title="Edit"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#settingModal"
                                                                    data-setting-payload="{{ $editPayloadB64 }}">
                                                                <i class="icon-mdi-pencil"></i>
                                                            </button>
                                                        @endcan
                                                        @can('admin.settings.delete')
                                                            @if($setting->is_default)
                                                                <button type="button" class="btn btn-sm btn-danger" disabled title="Built-in settings cannot be deleted">
                                                                    <i class="icon-mdi-delete"></i>
                                                                </button>
                                                            @else
                                                                <button type="button"
                                                                        class="btn btn-sm btn-danger setting-delete-btn"
                                                                        title="Delete"
                                                                        data-id="{{ (int) $setting->id }}">
                                                                    <i class="icon-mdi-delete"></i>
                                                                </button>
                                                            @endif
                                                        @endcan
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="text-center text-muted py-4">No settings in this section.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<div class="modal fade" id="settingModal" tabindex="-1" aria-labelledby="settingModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="settingModalLabel">Add setting</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="setting-form" method="POST" action="{{ route('admin.settings.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3" id="setting-group-wrap">
                        <label for="setting-group" class="form-label">Group</label>
                        <select class="form-select" id="setting-group" name="group_name" required>
                            @foreach($formGroupNames as $groupName)
                                <option value="{{ $groupName }}">{{ \App\Models\Setting::groupLabel($groupName) }}</option>
                            @endforeach
                        </select>
                        <small class="text-muted d-block mt-1">Choose which section this key belongs to.</small>
                    </div>
                    <div class="mb-3" id="setting-key-wrap">
                        <label for="setting-key" class="form-label">Key</label>
                        <input type="text" class="form-control" id="setting-key" name="key" required
                               placeholder="e.g. shipping_fallback_rate" autocomplete="off">
                        <small class="text-muted d-block mt-1">Lowercase, use underscores. Cannot be changed for built-in keys.</small>
                    </div>
                    <div id="setting-value-container">
                        <div class="mb-0" id="value-textarea-wrap">
                            <label for="setting-value" class="form-label">Value</label>
                            <textarea class="form-control" id="setting-value" name="value" rows="4" placeholder="Leave empty for null"></textarea>
                        </div>
                        <div class="mb-0 d-none" id="value-radio-wrap">
                            <label class="form-label d-block">Value</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="value_radio" id="value_yes" value="1">
                                <label class="form-check-label" for="value_yes">Enabled (Show Modal)</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="value_radio" id="value_no" value="0">
                                <label class="form-check-label" for="value_no">Disabled (Direct Download)</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@php
    $settingsStoreUrl = route('admin.settings.store');
    $settingsBaseUrl = url('/admin/settings');
@endphp
<script type="text/javascript" src="{{ asset('vendor/jsvalidation/js/jsvalidation.js')}}"></script>
{!! JsValidator::formRequest('App\Http\Requests\Backend\SettingRequest', '#setting-form') !!}
<script>
function decodeSettingPayloadFromB64(b64) {
    if (!b64 || typeof b64 !== 'string') {
        return null;
    }
    try {
        const binary = atob(b64.replace(/\s/g, ''));
        const bytes = new Uint8Array(binary.length);
        for (let i = 0; i < binary.length; i++) {
            bytes[i] = binary.charCodeAt(i);
        }
        const json = new TextDecoder('utf-8').decode(bytes);
        return JSON.parse(json);
    } catch (err) {
        return null;
    }
}

const SettingsAdmin = {
    activeSection: (function () {
        const el = document.querySelector('#settings-section-tabs .active');
        return el ? el.getAttribute('data-section') : 'general';
    })(),

    init() {
        this.bindTabShown();
        this.bindModal();
        this.bindForm();
        this.bindDelete();
    },

    bindTabShown() {
        $('#settings-section-tabs [data-bs-toggle="pill"]').on('shown.bs.tab', (e) => {
            this.activeSection = $(e.target).attr('data-section') || 'general';
        });
    },

    bindModal() {
        const modalEl = document.getElementById('settingModal');
        if (!modalEl) {
            return;
        }
        let pendingPayloadB64 = null;
        document.addEventListener('click', (ev) => {
            const t = ev.target;
            if (!t || typeof t.closest !== 'function') {
                return;
            }
            const editBtn = t.closest('.setting-edit-btn');
            if (editBtn) {
                pendingPayloadB64 = editBtn.getAttribute('data-setting-payload');
                return;
            }
            if (t.closest('#setting-add-btn')) {
                pendingPayloadB64 = null;
            }
        }, true);

        // Native listener: jQuery's show.bs.modal wrapper often drops relatedTarget for Bootstrap 5 events.
        modalEl.addEventListener('show.bs.modal', (e) => {
            const related = e.relatedTarget;
            const editBtnEl = related && related.closest ? related.closest('.setting-edit-btn') : null;
            let payloadB64 = editBtnEl ? editBtnEl.getAttribute('data-setting-payload') : null;
            if (!payloadB64 && pendingPayloadB64) {
                payloadB64 = pendingPayloadB64;
            }
            pendingPayloadB64 = null;

            const $form = $('#setting-form');
            $form.find('input[name="_method"]').remove();

            const payload = decodeSettingPayloadFromB64(payloadB64);
            if (payloadB64 && !payload) {
                toastr.error('Could not load this setting for editing.');
            }
            if (payload) {
                $('#settingModalLabel').text('Edit setting');
                $form.attr('action', @json($settingsBaseUrl) + '/' + payload.id);
                $('<input>', { type: 'hidden', name: '_method', value: 'PUT' }).appendTo($form);

                const $key = $('#setting-key');
                const $group = $('#setting-group');
                const $keyWrap = $('#setting-key-wrap');
                const $groupWrap = $('#setting-group-wrap');
                if (payload.is_default) {
                    $key.val(payload.key || '').prop('readonly', true);
                    $keyWrap.find('small').text('Built-in key; only the value can be changed.');
                    $group.val(payload.group_name || 'general').prop('disabled', true);
                    $groupWrap.find('small').text('Built-in group cannot be changed.');
                } else {
                    $key.val(payload.key || '').prop('readonly', false);
                    $keyWrap.find('small').text('You can change the key; ensure it stays unique.');
                    $group.val(payload.group_name || 'general').prop('disabled', false);
                    $groupWrap.find('small').text('Choose which section this key belongs to.');
                }
                const $valueTextarea = $('#setting-value');
                const $textareaWrap = $('#value-textarea-wrap');
                const $radioWrap = $('#value-radio-wrap');

                if (payload.key === 'brochure_lead_capture') {
                    $textareaWrap.addClass('d-none');
                    $valueTextarea.prop('disabled', true);
                    $radioWrap.removeClass('d-none');
                    
                    // Explicitly set the radio button based on the current value
                    if (payload.value == '1') {
                        $('#value_yes').prop('checked', true);
                    } else {
                        $('#value_no').prop('checked', true);
                    }
                } else {
                    $textareaWrap.removeClass('d-none');
                    $valueTextarea.prop('disabled', false);
                    $radioWrap.addClass('d-none');
                    $valueTextarea.val(payload.value != null ? payload.value : '');
                }
            } else {
                $('#settingModalLabel').text('Add setting');
                $form.attr('action', @json($settingsStoreUrl));
                $form[0].reset();
                $('#setting-key').prop('readonly', false);
                $('#setting-key-wrap').find('small').text('Lowercase, use underscores. Cannot be changed for built-in keys.');
                $('#setting-group').prop('disabled', false);
                $('#setting-group-wrap').find('small').text('Choose which section this key belongs to.');
                $('#setting-group').val(this.activeSection);
                
                $('#value-textarea-wrap').removeClass('d-none');
                $('#setting-value').prop('disabled', false);
                $('#value-radio-wrap').addClass('d-none');
                $('input[name="value_radio"]').prop('checked', false);
            }
        });
        modalEl.addEventListener('hidden.bs.modal', () => {
            $('#setting-group').prop('disabled', false);
        });
    },

    bindForm() {
        $('#setting-form').on('submit', (e) => {
            e.preventDefault();
            const $form = $('#setting-form');
            const $group = $('#setting-group');
            const $key = $('#setting-key');
            const $valueTextarea = $('#setting-value');
            
            // Handle radio value for brochure_lead_capture
            if ($key.val() === 'brochure_lead_capture') {
                const radioVal = $('input[name="value_radio"]:checked').val();
                // Ensure the hidden textarea is enabled and updated before FormData is created
                $valueTextarea.prop('disabled', false).val(radioVal);
            }

            const wasGroupDisabled = $group.prop('disabled');
            $group.prop('disabled', false);
            if (!$form.valid()) {
                if (wasGroupDisabled) {
                    $group.prop('disabled', true);
                }
                // Re-disable if it's the brochure toggle
                if ($key.val() === 'brochure_lead_capture') {
                    $valueTextarea.prop('disabled', true);
                }
                return;
            }
            const formData = new FormData($form[0]);
            if (wasGroupDisabled) {
                $group.prop('disabled', true);
            }
            // Re-disable if it's the brochure toggle
            if ($key.val() === 'brochure_lead_capture') {
                $valueTextarea.prop('disabled', true);
            }
            $.ajax({
                url: $form.attr('action'),
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success(res) {
                    if (res.success) {
                        $('#settingModal').modal('hide');
                        toastr.success(res.message);
                        if (res.data && res.data.id) {
                            const display = (res.data.value != null && res.data.value !== '')
                                ? String(res.data.value)
                                : '—';
                            const $row = $(`tr[data-setting-id="${res.data.id}"]`);
                            if ($row.length) {
                                // 1. Update the visible text
                                $row.find('.setting-value').text(display);
                                
                                // 2. Update the payload on the edit button so subsequent edits have the new value
                                const $btn = $row.find('.setting-edit-btn');
                                if ($btn.length) {
                                    try {
                                        const oldPayload = decodeSettingPayloadFromB64($btn.attr('data-setting-payload'));
                                        if (oldPayload) {
                                            oldPayload.value = res.data.value;
                                            // Encode back to B64 (handling UTF-8)
                                            const jsonStr = JSON.stringify(oldPayload);
                                            const newPayloadB64 = btoa(encodeURIComponent(jsonStr).replace(/%([0-9A-F]{2})/g, (match, p1) => {
                                                return String.fromCharCode('0x' + p1);
                                            }));
                                            $btn.attr('data-setting-payload', newPayloadB64);
                                        }
                                    } catch (e) {
                                        console.error('Failed to update button payload', e);
                                    }
                                }
                            }
                        }

                    } else {
                        toastr.error(res.message || 'Something went wrong.');
                    }
                },
                error(xhr) {
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        const errs = xhr.responseJSON.errors;
                        Object.keys(errs).forEach((k) => toastr.error(errs[k][0]));
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        toastr.error(xhr.responseJSON.message);
                    } else {
                        toastr.error('Request failed.');
                    }
                },
            });
        });
    },

    bindDelete() {
        $(document).on('click', '.setting-delete-btn', function () {
            const id = $(this).data('id');
            Swal.fire({
                title: 'Are you sure?',
                text: 'This setting will be removed.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it',
            }).then((result) => {
                if (!result.isConfirmed) {
                    return;
                }
                $.ajax({
                    url: @json($settingsBaseUrl) + '/' + id,
                    type: 'POST',
                    data: { _method: 'DELETE', _token: '{{ csrf_token() }}' },
                    success(res) {
                        if (res.success) {
                            toastr.success(res.message);
                            window.location.reload();
                        } else {
                            toastr.error(res.message || 'Could not delete.');
                        }
                    },
                    error(xhr) {
                        const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Could not delete.';
                        toastr.error(msg);
                    },
                });
            });
        });
    },
};

$(() => SettingsAdmin.init());
</script>
@endpush
