@extends('admin.adminmaster')

@section('title', 'Application settings')

@push('styles')
<style>
    /* Settings dashboard custom styles */
    .settings-nav-pills .nav-link {
        color: #495057;
        font-weight: 500;
        border-radius: 8px;
        padding: 0.75rem 1rem;
        transition: all 0.2s ease-in-out;
        border: 1px solid transparent;
        display: flex;
        align-items: center;
    }
    .settings-nav-pills .nav-link:hover {
        background-color: #f8f9fa;
        color: #005dab;
    }
    .settings-nav-pills .nav-link.active {
        background-color: #005dab;
        color: #ffffff;
        box-shadow: 0 4px 10px rgba(0, 93, 171, 0.25);
    }
    .settings-nav-pills .nav-link.active .badge {
        background-color: rgba(255, 255, 255, 0.25) !important;
        color: #ffffff !important;
    }
    .settings-keys-table code {
        font-size: 0.875rem;
        background-color: #f1f5f9;
        padding: 0.2rem 0.45rem;
        border-radius: 4px;
        color: #0f172a;
    }
    .setting-title-text {
        font-size: 0.95rem;
        font-weight: 600;
        color: #1e293b;
    }
    .setting-desc-text {
        font-size: 0.825rem;
        color: #64748b;
        line-height: 1.4;
    }
    .section-banner {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 8px;
        padding: 1.1rem 1.25rem;
        border-left: 4px solid #005dab;
    }
    .form-switch .form-check-input {
        width: 2.5em;
        height: 1.3em;
        cursor: pointer;
    }
    .form-switch .form-check-input:checked {
        background-color: #198754;
        border-color: #198754;
    }
    .option-radio-card {
        border-radius: 8px;
        transition: all 0.2s ease-in-out;
        cursor: pointer;
    }
    .option-radio-card:hover {
        border-color: #005dab !important;
        background-color: #f8faff;
    }
</style>
@endpush

@section('admincontent')
<div class="container-fluid">

    <!-- Page Header & Breadcrumb -->
    <div class="page-title-box d-sm-flex align-items-center justify-content-between mb-3">
        <div>
            <h4 class="mb-1 font-size-18 text-dark fw-bold">Application settings</h4>
            <p class="text-muted mb-0 small">Manage system configuration, security & device verification, tax, shipping, and storefront rules.</p>
        </div>
        <div class="d-flex align-items-center gap-2 mt-3 mt-sm-0">
            @can('admin.settings.create')
                <a href="javascript:void(0)"
                   class="btn btn-primary"
                   data-bs-toggle="modal"
                   data-bs-target="#settingModal"
                   id="setting-add-btn">
                    <i class="icon-mdi-plus me-1"></i> Add setting
                </a>
            @endcan
        </div>
    </div>

    <div class="row">
        <!-- Left: Sections Navigation -->
        <div class="col-lg-4 mb-4 mb-lg-0">
            <div class="card shadow-sm border-0 mb-3" style="border-radius: 10px;">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="card-title mb-0 fw-bold text-dark">
                        <i class="icon-mdi-view-grid-outline me-2 text-primary"></i>Configuration Sections
                    </h6>
                </div>
                <div class="card-body p-2">
                    <div class="nav flex-column nav-pills settings-nav-pills" id="settings-section-tabs" role="tablist" aria-orientation="vertical">
                        @foreach($settingsSections as $sectionId => $meta)
                            @php
                                $count = isset($settingsBySection[$sectionId]) ? $settingsBySection[$sectionId]->count() : 0;
                                $isSecurity = $sectionId === 'security';
                                $secSetting = $isSecurity && isset($settingsBySection[$sectionId]) ? $settingsBySection[$sectionId]->firstWhere('key', 'device_verification_enabled') : null;
                                $devVerifyOn = $secSetting && $secSetting->value == '1';
                            @endphp
                            <button type="button"
                                    class="nav-link @if($loop->first) active @endif mb-1 text-start"
                                    id="tab-{{ $sectionId }}"
                                    data-bs-toggle="pill"
                                    data-bs-target="#settings-pane-{{ $sectionId }}"
                                    data-section="{{ $sectionId }}"
                                    role="tab"
                                    aria-controls="settings-pane-{{ $sectionId }}"
                                    aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                                <i class="{{ $meta['icon'] ?? 'icon-mdi-cog-outline' }} me-2 font-size-18"></i>
                                <span class="flex-grow-1 text-truncate">{{ $meta['title'] }}</span>
                                
                                @if($isSecurity && $secSetting)
                                    @if($devVerifyOn)
                                        <span class="badge bg-success-subtle text-success me-1 px-2 py-1" style="font-size: 10px;" title="Device Verification Available">
                                            Active
                                        </span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-muted me-1 px-2 py-1" style="font-size: 10px;" title="Device Verification Inactive">
                                            Off
                                        </span>
                                    @endif
                                @endif
                                
                                <span class="badge rounded-pill bg-light text-muted ms-1">{{ $count }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Helpful Quick Guide Card -->
            <div class="card border-0 shadow-sm bg-light" style="border-radius: 10px;">
                <div class="card-body p-3">
                    <h6 class="fw-bold text-dark font-size-13 mb-2">
                        <i class="icon-mdi-information-outline me-1 text-primary"></i> Administrator Tip
                    </h6>
                    <p class="text-muted small mb-0">
                        Toggle switches allow instantaneous updates without needing full page reloads. Built-in keys are permanently mapped to core application subsystems.
                    </p>
                </div>
            </div>
        </div>

        <!-- Right: Settings Content Panels -->
        <div class="col-lg-8">
            <div class="card shadow-sm border-0" style="border-radius: 10px;">
                <div class="card-body p-4">
                    <div class="tab-content" id="settings-section-content">
                        @foreach($settingsSections as $sectionId => $meta)
                            @php
                                $sectionSettings = $settingsBySection[$sectionId] ?? collect();
                            @endphp
                            <div class="tab-pane fade @if($loop->first) show active @endif"
                                 id="settings-pane-{{ $sectionId }}"
                                 role="tabpanel"
                                 aria-labelledby="tab-{{ $sectionId }}">

                                <!-- Section Banner & Search -->
                                <div class="section-banner mb-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                                    <div class="d-flex align-items-center">
                                        <div class="me-3 p-2 bg-white rounded shadow-sm text-primary">
                                            <i class="{{ $meta['icon'] ?? 'icon-mdi-tune' }} font-size-22"></i>
                                        </div>
                                        <div>
                                            <h5 class="mb-1 text-dark fw-bold">{{ $meta['title'] }}</h5>
                                            <p class="text-muted mb-0 small">{{ $meta['description'] ?? 'Manage application configuration for this section.' }}</p>
                                        </div>
                                    </div>
                                    <div class="search-box" style="min-width: 240px;">
                                        <div class="position-relative">
                                            <input type="text"
                                                   class="form-control form-control-sm settings-search-input pe-4"
                                                   placeholder="Search in this section...">
                                            <i class="icon-mdi-magnify position-absolute top-50 end-0 translate-middle-y me-2 text-muted"></i>
                                        </div>
                                    </div>
                                </div>

                                <!-- Settings Table -->
                                <div class="table-responsive">
                                    <table class="table align-middle table-hover mb-0 w-100 settings-keys-table">
                                        <thead class="table-light">
                                            <tr>
                                                <th style="width: 52%;">Setting & Purpose</th>
                                                <th style="width: 33%;">Current Value / State</th>
                                                <th class="text-end" style="width: 15%;">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($sectionSettings as $setting)
                                                @php
                                                    $editPayload = [
                                                        'id' => $setting->id,
                                                        'key' => $setting->key,
                                                        'title' => $setting->title ?: ucwords(str_replace('_', ' ', $setting->key)),
                                                        'details' => $setting->details,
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
                                                    $isDeviceVerify = $setting->key === 'device_verification_enabled';
                                                    $isBrochureToggle = $setting->key === 'brochure_lead_capture';
                                                    $isBooleanToggle = $isDeviceVerify || $isBrochureToggle;
                                                @endphp
                                                <tr data-setting-id="{{ (int) $setting->id }}" class="setting-row">
                                                    <!-- Title, Key & Description -->
                                                    <td class="align-middle py-3">
                                                        <div class="d-flex align-items-center mb-1 flex-wrap gap-1">
                                                            <span class="setting-title-text text-dark">
                                                                {{ $setting->title ?: ucwords(str_replace('_', ' ', $setting->key)) }}
                                                            </span>
                                                            @if($setting->is_default)
                                                                <span class="badge bg-light text-primary border" style="font-size: 10px;">Built-in</span>
                                                            @else
                                                                <span class="badge bg-light text-muted border" style="font-size: 10px;">Custom</span>
                                                            @endif
                                                        </div>
                                                        <div class="mb-1">
                                                            <code class="text-primary font-monospace">{{ $setting->key }}</code>
                                                        </div>
                                                        @if($setting->details)
                                                            <div class="setting-desc-text mt-1">
                                                                {{ $setting->details }}
                                                            </div>
                                                        @endif
                                                    </td>

                                                    <!-- Value / State Display -->
                                                    <td class="align-middle py-3">
                                                        @if($isDeviceVerify)
                                                            <!-- Dedicated Device Verification UI -->
                                                            <div class="setting-value-block">
                                                                <div class="mb-1">
                                                                    <span class="badge setting-status-badge {{ $setting->value == '1' ? 'bg-success text-white' : 'bg-secondary text-white' }} px-2 py-1" style="font-size: 11px;">
                                                                        <i class="{{ $setting->value == '1' ? 'icon-mdi-shield-check' : 'icon-mdi-shield-off' }} me-1"></i>
                                                                        <span class="status-badge-text">{{ $setting->value == '1' ? 'Available (Enabled)' : 'Unavailable (Disabled)' }}</span>
                                                                    </span>
                                                                </div>
                                                                @can('admin.settings.edit')
                                                                    <div class="form-check form-switch mb-0 d-inline-flex align-items-center">
                                                                        <input class="form-check-input setting-quick-toggle"
                                                                               type="checkbox"
                                                                               role="switch"
                                                                               id="quick-toggle-{{ $setting->id }}"
                                                                               data-id="{{ $setting->id }}"
                                                                               data-key="{{ $setting->key }}"
                                                                               {{ $setting->value == '1' ? 'checked' : '' }}>
                                                                        <label class="form-check-label text-muted small ms-2 cursor-pointer" for="quick-toggle-{{ $setting->id }}">
                                                                            <span class="toggle-action-label">{{ $setting->value == '1' ? 'Turn Off OTP' : 'Turn On OTP' }}</span>
                                                                        </label>
                                                                    </div>
                                                                @endcan
                                                            </div>
                                                        @elseif($isBrochureToggle)
                                                            <!-- Dedicated Brochure Lead Capture UI -->
                                                            <div class="setting-value-block">
                                                                <div class="mb-1">
                                                                    <span class="badge setting-status-badge {{ $setting->value == '1' ? 'bg-success text-white' : 'bg-secondary text-white' }} px-2 py-1" style="font-size: 11px;">
                                                                        <i class="{{ $setting->value == '1' ? 'icon-mdi-check-circle' : 'icon-mdi-close-circle' }} me-1"></i>
                                                                        <span class="status-badge-text">{{ $setting->value == '1' ? 'Enabled (Lead Form)' : 'Disabled (Direct File)' }}</span>
                                                                    </span>
                                                                </div>
                                                                @can('admin.settings.edit')
                                                                    <div class="form-check form-switch mb-0 d-inline-flex align-items-center">
                                                                        <input class="form-check-input setting-quick-toggle"
                                                                               type="checkbox"
                                                                               role="switch"
                                                                               id="quick-toggle-{{ $setting->id }}"
                                                                               data-id="{{ $setting->id }}"
                                                                               data-key="{{ $setting->key }}"
                                                                               {{ $setting->value == '1' ? 'checked' : '' }}>
                                                                        <label class="form-check-label text-muted small ms-2 cursor-pointer" for="quick-toggle-{{ $setting->id }}">
                                                                            <span class="toggle-action-label">{{ $setting->value == '1' ? 'Disable Modal' : 'Enable Modal' }}</span>
                                                                        </label>
                                                                    </div>
                                                                @endcan
                                                            </div>
                                                        @elseif($sectionId === 'orders')
                                                            <!-- Order Status Display -->
                                                            <div>
                                                                <span class="badge bg-primary text-uppercase px-2 py-1 setting-value font-monospace">
                                                                    <i class="icon-mdi-tag-outline me-1"></i>{{ $setting->value ?? '—' }}
                                                                </span>
                                                            </div>
                                                        @elseif(str_contains($setting->key, 'multiplier'))
                                                            <!-- Multiplier Display -->
                                                            <div class="d-flex align-items-baseline">
                                                                <span class="fw-bold font-size-15 text-dark setting-value">{{ $setting->value ?? '—' }}</span>
                                                                <span class="text-muted small ms-1">multiplier factor</span>
                                                            </div>
                                                        @elseif(str_contains($setting->key, 'tax') && is_numeric($setting->value))
                                                            <!-- Tax Percentage Display -->
                                                            <div class="d-flex align-items-baseline">
                                                                <span class="fw-bold font-size-15 text-dark setting-value">{{ ((float)$setting->value * 100) }}%</span>
                                                                <span class="text-muted small ms-1">({{ $setting->value }})</span>
                                                            </div>
                                                        @elseif((str_contains($setting->key, 'rate') || str_contains($setting->key, 'threshold')) && is_numeric($setting->value))
                                                            <!-- Currency Display in Base Currency (USD) -->
                                                            <div class="d-flex align-items-baseline">
                                                                <span class="fw-bold font-size-15 text-dark setting-value">{{ $baseCurrency->currency_symbol ?? '$' }}{{ number_format((float)$setting->value, 2) }}</span>
                                                                <span class="text-muted small ms-1">{{ $baseCurrency->code ?? 'USD' }}</span>
                                                            </div>
                                                        @elseif($sectionId === 'shop_messages')
                                                            <!-- Storefront Message Preview -->
                                                            <div class="p-2 bg-light border-start border-3 border-primary text-muted small setting-value" style="max-height: 80px; overflow-y: auto;">
                                                                {{ $setting->value ?? '— (No message configured)' }}
                                                            </div>
                                                        @else
                                                            <!-- Generic Value -->
                                                            <div class="setting-value text-dark fw-medium">
                                                                {{ $setting->value ?? '—' }}
                                                            </div>
                                                        @endif
                                                    </td>

                                                    <!-- Action Buttons -->
                                                    <td class="align-middle text-end text-nowrap py-3">
                                                        @can('admin.settings.edit')
                                                            <button type="button"
                                                                    class="btn btn-sm btn-outline-success setting-edit-btn me-1 shadow-sm"
                                                                    title="Edit setting"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#settingModal"
                                                                    data-setting-payload="{{ $editPayloadB64 }}">
                                                                <i class="icon-mdi-pencil"></i>
                                                            </button>
                                                        @endcan
                                                        @can('admin.settings.delete')
                                                            @if($setting->is_default)
                                                                <button type="button" class="btn btn-sm btn-outline-danger opacity-50" disabled title="Built-in settings cannot be deleted">
                                                                    <i class="icon-mdi-delete"></i>
                                                                </button>
                                                            @else
                                                                <button type="button"
                                                                        class="btn btn-sm btn-outline-danger setting-delete-btn shadow-sm"
                                                                        title="Delete setting"
                                                                        data-id="{{ (int) $setting->id }}">
                                                                    <i class="icon-mdi-delete"></i>
                                                                </button>
                                                            @endif
                                                        @endcan
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="3" class="text-center text-muted py-5">
                                                        <i class="icon-mdi-tune-variant font-size-36 text-muted mb-2 d-block"></i>
                                                        No settings found in this section.
                                                    </td>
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

<!-- Add / Edit Setting Modal -->
<div class="modal fade" id="settingModal" tabindex="-1" aria-labelledby="settingModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg border-0" style="border-radius: 12px;">
            <div class="modal-header border-bottom py-3">
                <h5 class="modal-title fw-bold text-dark" id="settingModalLabel">Add setting</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="setting-form" method="POST" action="{{ route('admin.settings.store') }}">
                @csrf
                <div class="modal-body p-4">
                    <!-- Title -->
                    <div class="mb-3" id="setting-title-wrap">
                        <label for="setting-title" class="form-label fw-bold">Title / Display Label</label>
                        <input type="text" class="form-control" id="setting-title" name="title"
                               placeholder="e.g. Device Verification (Email OTP)">
                        <small class="text-muted d-block mt-1">Friendly name displayed in the settings management table.</small>
                    </div>

                    <!-- Group -->
                    <div class="mb-3" id="setting-group-wrap">
                        <label for="setting-group" class="form-label fw-bold">Section / Group</label>
                        <select class="form-select" id="setting-group" name="group_name" required>
                            @foreach($formGroupNames as $groupName)
                                <option value="{{ $groupName }}">{{ \App\Models\Setting::groupLabel($groupName) }}</option>
                            @endforeach
                        </select>
                        <small class="text-muted d-block mt-1">Choose which configuration section this setting belongs to.</small>
                    </div>

                    <!-- Key -->
                    <div class="mb-3" id="setting-key-wrap">
                        <label for="setting-key" class="form-label fw-bold">Setting Key</label>
                        <input type="text" class="form-control font-monospace" id="setting-key" name="key" required
                               placeholder="e.g. shipping_fallback_rate" autocomplete="off">
                        <small class="text-muted d-block mt-1">Lowercase, underscore-separated. Unique key identifier used in code.</small>
                    </div>

                    <!-- Details / Instructions -->
                    <div class="mb-3" id="setting-details-wrap">
                        <label for="setting-details" class="form-label fw-bold">Description / Details</label>
                        <textarea class="form-control" id="setting-details" name="details" rows="2"
                                  placeholder="Describe the function and impact of this setting..."></textarea>
                    </div>

                    <!-- Value Inputs Container -->
                    <div id="setting-value-container">
                        <!-- 1. Dedicated Device Verification Options -->
                        <div class="mb-3 d-none" id="value-device-verify-wrap">
                            <label class="form-label d-block fw-bold mb-2">Device Verification Enforcement</label>
                            
                            <div class="card border mb-2 p-3 option-radio-card" onclick="$('#dev_verify_yes').prop('checked', true)">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="value_device_verify" id="dev_verify_yes" value="1">
                                    <label class="form-check-label fw-bold text-success cursor-pointer" for="dev_verify_yes">
                                        <i class="icon-mdi-shield-check me-1"></i> Available (Enabled - Active OTP)
                                    </label>
                                    <div class="text-muted small mt-1">
                                        Enforce 6-digit email OTP verification whenever customers sign in from unrecognized browsers or devices. Unverified devices must complete verification to access account features.
                                    </div>
                                </div>
                            </div>

                            <div class="card border mb-0 p-3 option-radio-card" onclick="$('#dev_verify_no').prop('checked', true)">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="value_device_verify" id="dev_verify_no" value="0">
                                    <label class="form-check-label fw-bold text-secondary cursor-pointer" for="dev_verify_no">
                                        <i class="icon-mdi-shield-off me-1"></i> Unavailable (Disabled - Bypass OTP)
                                    </label>
                                    <div class="text-muted small mt-1">
                                        Bypass device verification completely. Customers log in directly from any computer or mobile browser without receiving OTP prompts.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 2. Dedicated Brochure Lead Capture Radios -->
                        <div class="mb-3 d-none" id="value-brochure-wrap">
                            <label class="form-label d-block fw-bold mb-2">Brochure Download Behavior</label>
                            <div class="form-check form-check-inline me-4">
                                <input class="form-check-input" type="radio" name="value_brochure" id="brochure_yes" value="1">
                                <label class="form-check-label fw-medium cursor-pointer" for="brochure_yes">
                                    <span class="text-success fw-bold">Enabled</span> (Show Lead Capture Modal)
                                </label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="value_brochure" id="brochure_no" value="0">
                                <label class="form-check-label fw-medium cursor-pointer" for="brochure_no">
                                    <span class="text-secondary fw-bold">Disabled</span> (Direct File Download)
                                </label>
                            </div>
                        </div>

                        <!-- 3. Dedicated Order Status Dropdown -->
                        <div class="mb-3 d-none" id="value-order-status-wrap">
                            <label for="setting-order-status" class="form-label fw-bold">Order Status Code</label>
                            <select class="form-select" id="setting-order-status">
                                @foreach($orderStatuses ?? [] as $st)
                                    <option value="{{ $st->code }}">{{ $st->label }} ({{ $st->code }})</option>
                                @endforeach
                            </select>
                            <small class="text-muted d-block mt-1">Select from defined order status records.</small>
                        </div>

                        <!-- 4. Default Textarea Value -->
                        <div class="mb-0" id="value-textarea-wrap">
                            <label for="setting-value" class="form-label fw-bold">Value</label>
                            <textarea class="form-control" id="setting-value" name="value" rows="4" placeholder="Enter setting value (leave blank for null)"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2 border-top">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" id="setting-submit-btn">
                        <i class="icon-mdi-content-save me-1"></i> Save Changes
                    </button>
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

function encodeSettingPayloadToB64(obj) {
    try {
        const jsonStr = JSON.stringify(obj);
        return btoa(encodeURIComponent(jsonStr).replace(/%([0-9A-F]{2})/g, (match, p1) => {
            return String.fromCharCode('0x' + p1);
        }));
    } catch (e) {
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
        this.bindQuickToggle();
        this.bindSearch();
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

            const $title = $('#setting-title');
            const $key = $('#setting-key');
            const $group = $('#setting-group');
            const $details = $('#setting-details');
            const $keyWrap = $('#setting-key-wrap');
            const $groupWrap = $('#setting-group-wrap');

            const $textareaWrap = $('#value-textarea-wrap');
            const $valueTextarea = $('#setting-value');
            const $devVerifyWrap = $('#value-device-verify-wrap');
            const $brochureWrap = $('#value-brochure-wrap');
            const $orderStatusWrap = $('#value-order-status-wrap');

            // Reset all input visibility
            $textareaWrap.addClass('d-none');
            $devVerifyWrap.addClass('d-none');
            $brochureWrap.addClass('d-none');
            $orderStatusWrap.addClass('d-none');
            $valueTextarea.prop('disabled', false);

            if (payload) {
                $('#settingModalLabel').text('Edit setting: ' + (payload.title || payload.key));
                $form.attr('action', @json($settingsBaseUrl) + '/' + payload.id);
                $('<input>', { type: 'hidden', name: '_method', value: 'PUT' }).appendTo($form);

                $title.val(payload.title || '');
                $details.val(payload.details || '');

                if (payload.is_default) {
                    $key.val(payload.key || '').prop('readonly', true);
                    $keyWrap.find('small').text('Built-in key cannot be renamed.');
                    $group.val(payload.group_name || 'general').prop('disabled', true);
                    $groupWrap.find('small').text('Built-in group cannot be modified.');
                } else {
                    $key.val(payload.key || '').prop('readonly', false);
                    $keyWrap.find('small').text('Lowercase, underscore-separated.');
                    $group.val(payload.group_name || 'general').prop('disabled', false);
                    $groupWrap.find('small').text('Choose which section this key belongs to.');
                }

                // Choose appropriate value input based on setting key or group
                if (payload.key === 'device_verification_enabled') {
                    $devVerifyWrap.removeClass('d-none');
                    if (payload.value == '1') {
                        $('#dev_verify_yes').prop('checked', true);
                    } else {
                        $('#dev_verify_no').prop('checked', true);
                    }
                } else if (payload.key === 'brochure_lead_capture') {
                    $brochureWrap.removeClass('d-none');
                    if (payload.value == '1') {
                        $('#brochure_yes').prop('checked', true);
                    } else {
                        $('#brochure_no').prop('checked', true);
                    }
                } else if (payload.group_name === 'orders') {
                    $orderStatusWrap.removeClass('d-none');
                    $('#setting-order-status').val(payload.value || '');
                } else {
                    $textareaWrap.removeClass('d-none');
                    $valueTextarea.val(payload.value != null ? payload.value : '');
                }
            } else {
                $('#settingModalLabel').text('Add new setting');
                $form.attr('action', @json($settingsStoreUrl));
                $form[0].reset();
                $key.prop('readonly', false);
                $keyWrap.find('small').text('Lowercase, underscore-separated.');
                $group.prop('disabled', false);
                $groupWrap.find('small').text('Choose which section this key belongs to.');
                $group.val(this.activeSection);

                $textareaWrap.removeClass('d-none');
                $valueTextarea.val('');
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

            // Synchronize specialized inputs into main textarea before FormData capture
            if ($key.val() === 'device_verification_enabled') {
                const radioVal = $('input[name="value_device_verify"]:checked').val() || '0';
                $valueTextarea.val(radioVal);
            } else if ($key.val() === 'brochure_lead_capture') {
                const radioVal = $('input[name="value_brochure"]:checked').val() || '0';
                $valueTextarea.val(radioVal);
            } else if ($('#setting-group').val() === 'orders' && !$('#value-order-status-wrap').hasClass('d-none')) {
                $valueTextarea.val($('#setting-order-status').val());
            }

            const wasGroupDisabled = $group.prop('disabled');
            $group.prop('disabled', false);

            if (!$form.valid()) {
                if (wasGroupDisabled) {
                    $group.prop('disabled', true);
                }
                return;
            }

            const formData = new FormData($form[0]);
            if (wasGroupDisabled) {
                $group.prop('disabled', true);
            }

            const $submitBtn = $('#setting-submit-btn');
            const originalBtnHtml = $submitBtn.html();
            $submitBtn.prop('disabled', true).html('<i class="icon-mdi-loading icon-spin me-1"></i> Saving...');

            $.ajax({
                url: $form.attr('action'),
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success(res) {
                    $submitBtn.prop('disabled', false).html(originalBtnHtml);
                    if (res.success) {
                        $('#settingModal').modal('hide');
                        toastr.success(res.message);

                        if (res.data && res.data.id) {
                            const updated = res.data;
                            const $row = $(`tr[data-setting-id="${updated.id}"]`);

                            if ($row.length) {
                                // 1. Update Title and Details in row
                                if (updated.title) {
                                    $row.find('.setting-title-text').text(updated.title);
                                }
                                if (updated.details) {
                                    $row.find('.setting-desc-text').text(updated.details);
                                }

                                // 2. Update value display
                                if (updated.key === 'device_verification_enabled') {
                                    const isAvailable = updated.value == '1';
                                    const $badge = $row.find('.setting-status-badge');
                                    const $toggle = $row.find('.setting-quick-toggle');
                                    const $actionLabel = $row.find('.toggle-action-label');

                                    if (isAvailable) {
                                        $badge.removeClass('bg-secondary').addClass('bg-success')
                                            .html('<i class="icon-mdi-shield-check me-1"></i><span class="status-badge-text">Available (Enabled)</span>');
                                        $toggle.prop('checked', true);
                                        $actionLabel.text('Turn Off OTP');
                                    } else {
                                        $badge.removeClass('bg-success').addClass('bg-secondary')
                                            .html('<i class="icon-mdi-shield-off me-1"></i><span class="status-badge-text">Unavailable (Disabled)</span>');
                                        $toggle.prop('checked', false);
                                        $actionLabel.text('Turn On OTP');
                                    }
                                } else if (updated.key === 'brochure_lead_capture') {
                                    const isEnabled = updated.value == '1';
                                    const $badge = $row.find('.setting-status-badge');
                                    const $toggle = $row.find('.setting-quick-toggle');
                                    const $actionLabel = $row.find('.toggle-action-label');

                                    if (isEnabled) {
                                        $badge.removeClass('bg-secondary').addClass('bg-success')
                                            .html('<i class="icon-mdi-check-circle me-1"></i><span class="status-badge-text">Enabled (Lead Form)</span>');
                                        $toggle.prop('checked', true);
                                        $actionLabel.text('Disable Modal');
                                    } else {
                                        $badge.removeClass('bg-success').addClass('bg-secondary')
                                            .html('<i class="icon-mdi-close-circle me-1"></i><span class="status-badge-text">Disabled (Direct File)</span>');
                                        $toggle.prop('checked', false);
                                        $actionLabel.text('Enable Modal');
                                    }
                                } else {
                                    const display = (updated.value != null && updated.value !== '') ? String(updated.value) : '—';
                                    $row.find('.setting-value').text(display);
                                }

                                // 3. Update edit button payload
                                const $btn = $row.find('.setting-edit-btn');
                                if ($btn.length) {
                                    const payload = decodeSettingPayloadFromB64($btn.attr('data-setting-payload')) || {};
                                    payload.value = updated.value;
                                    payload.title = updated.title;
                                    payload.details = updated.details;
                                    $btn.attr('data-setting-payload', encodeSettingPayloadToB64(payload));
                                }
                            }
                        } else {
                            setTimeout(() => window.location.reload(), 700);
                        }
                    } else {
                        toastr.error(res.message || 'Something went wrong.');
                    }
                },
                error(xhr) {
                    $submitBtn.prop('disabled', false).html(originalBtnHtml);
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        const errs = xhr.responseJSON.errors;
                        Object.keys(errs).forEach((k) => toastr.error(errs[k][0]));
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        toastr.error(xhr.responseJSON.message);
                    } else {
                        toastr.error('Request failed. Please try again.');
                    }
                },
            });
        });
    },

    bindQuickToggle() {
        $(document).on('change', '.setting-quick-toggle', function () {
            const $toggle = $(this);
            const id = $toggle.data('id');
            const key = $toggle.data('key');
            const isChecked = $toggle.is(':checked');
            const newValue = isChecked ? '1' : '0';
            const $row = $(`tr[data-setting-id="${id}"]`);

            $toggle.prop('disabled', true);

            $.ajax({
                url: @json($settingsBaseUrl) + '/' + id,
                type: 'POST',
                data: {
                    _method: 'PUT',
                    _token: '{{ csrf_token() }}',
                    value: newValue,
                },
                success(res) {
                    $toggle.prop('disabled', false);
                    if (res.success) {
                        if (key === 'device_verification_enabled') {
                            const isAvailable = newValue === '1';
                            const $badge = $row.find('.setting-status-badge');
                            const $actionLabel = $row.find('.toggle-action-label');

                            if (isAvailable) {
                                $badge.removeClass('bg-secondary').addClass('bg-success')
                                    .html('<i class="icon-mdi-shield-check me-1"></i><span class="status-badge-text">Available (Enabled)</span>');
                                $actionLabel.text('Turn Off OTP');
                                toastr.success('Device verification is now Available (Email OTP enabled)');
                            } else {
                                $badge.removeClass('bg-success').addClass('bg-secondary')
                                    .html('<i class="icon-mdi-shield-off me-1"></i><span class="status-badge-text">Unavailable (Disabled)</span>');
                                $actionLabel.text('Turn On OTP');
                                toastr.warning('Device verification is now Unavailable (Email OTP disabled)');
                            }
                        } else if (key === 'brochure_lead_capture') {
                            const isEnabled = newValue === '1';
                            const $badge = $row.find('.setting-status-badge');
                            const $actionLabel = $row.find('.toggle-action-label');

                            if (isEnabled) {
                                $badge.removeClass('bg-secondary').addClass('bg-success')
                                    .html('<i class="icon-mdi-check-circle me-1"></i><span class="status-badge-text">Enabled (Lead Form)</span>');
                                $actionLabel.text('Disable Modal');
                                toastr.success('Brochure lead capture modal enabled');
                            } else {
                                $badge.removeClass('bg-success').addClass('bg-secondary')
                                    .html('<i class="icon-mdi-close-circle me-1"></i><span class="status-badge-text">Disabled (Direct File)</span>');
                                $actionLabel.text('Enable Modal');
                                toastr.info('Direct brochure download enabled');
                            }
                        } else {
                            toastr.success(res.message);
                        }

                        // Update edit payload
                        const $btn = $row.find('.setting-edit-btn');
                        if ($btn.length) {
                            const payload = decodeSettingPayloadFromB64($btn.attr('data-setting-payload')) || {};
                            payload.value = newValue;
                            $btn.attr('data-setting-payload', encodeSettingPayloadToB64(payload));
                        }
                    } else {
                        $toggle.prop('checked', !isChecked);
                        toastr.error(res.message || 'Could not update setting.');
                    }
                },
                error(xhr) {
                    $toggle.prop('disabled', false);
                    $toggle.prop('checked', !isChecked);
                    const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Toggle update failed.';
                    toastr.error(msg);
                },
            });
        });
    },

    bindSearch() {
        $('.settings-search-input').on('keyup', function () {
            const query = $(this).val().toLowerCase().trim();
            const $pane = $(this).closest('.tab-pane');
            const $rows = $pane.find('.settings-keys-table tbody tr.setting-row');

            $rows.each(function () {
                const text = $(this).text().toLowerCase();
                if (text.indexOf(query) !== -1) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        });
    },

    bindDelete() {
        $(document).on('click', '.setting-delete-btn', function () {
            const id = $(this).data('id');
            Swal.fire({
                title: 'Are you sure?',
                text: 'This custom setting will be permanently removed.',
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
                            $(`tr[data-setting-id="${id}"]`).fadeOut(300, function () { $(this).remove(); });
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
