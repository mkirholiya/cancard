@extends('admin.adminmaster')

@section('title', 'Edit Template: ' . $template->name)

@push('styles')
    <style>
        .editor-card {
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        }

        .var-chip,
        .var-btn {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            color: #0369a1;
            font-family: Consolas, monospace;
            font-size: 0.78rem;
            padding: 4px 10px;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.15s ease, border-color 0.15s ease, color 0.15s ease, box-shadow 0.15s ease;
            user-select: none;
            line-height: 1.4;
            position: relative;
        }

        .var-chip:hover,
        .var-btn:hover {
            background: #e0f2fe;
            border-color: #0284c7;
            color: #0284c7;
            box-shadow: 0 1px 3px rgba(3, 105, 161, 0.15);
        }

        .var-btn:active {
            background: #bae6fd;
        }

        .var-card-item {
            padding: 10px 12px;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            margin-bottom: 8px;
            transition: background 0.15s;
        }

        .var-card-item:hover {
            background: #ffffff;
            border-color: #cbd5e1;
        }

        .editor-textarea {
            font-family: Consolas, 'Courier New', monospace;
            font-size: 13.5px;
            line-height: 1.6;
            background: #f8fafc;
            color: #0f172a;
            min-height: 500px;
            resize: vertical;
        }

        .editor-textarea:focus {
            background: #ffffff;
            border-color: #005dab;
            box-shadow: 0 0 0 0.2rem rgba(0, 93, 171, 0.15);
        }

        .preview-frame {
            width: 100%;
            min-height: 580px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background: #ffffff;
            transition: width 0.2s ease;
        }

        .preview-frame.mobile {
            max-width: 375px;
            margin: 0 auto;
            display: block;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .editor-toolbar {
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            border-bottom: 0;
            border-top-left-radius: 6px;
            border-top-right-radius: 6px;
            padding: 6px 10px;
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            align-items: center;
        }

        .editor-toolbar .btn-tool {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            color: #334155;
            padding: 3px 8px;
            font-size: 0.8rem;
            border-radius: 4px;
            cursor: pointer;
        }

        .editor-toolbar .btn-tool:hover {
            background: #e2e8f0;
            color: #0f172a;
        }
    </style>
@endpush

@section('admincontent')
    <div class="container-fluid py-3">

        {{-- Breadcrumb & Top Bar --}}
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 font-size-13">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.email-templates.index') }}">Email Templates</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $template->name }}</li>
                </ol>
            </nav>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('admin.email-templates.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="icon-mdi-arrow-left me-1"></i> Back to Templates
                </a>
                <button type="button" class="btn btn-outline-primary btn-sm" id="btnOpenTestModal">
                    <i class="icon-mdi-send me-1"></i> Send Test Email
                </button>
            </div>
        </div>

        {{-- Header Banner Card --}}
        <div class="card editor-card mb-4">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                    <div>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <h4 class="mb-0 fw-bold" style="color: #0f172a;">{{ $template->name }}</h4>
                            <code class="font-size-12 px-2 py-1"
                                style="background: #f1f5f9; border-radius: 4px; color: #475569;">
                                {{ $template->code }}
                            </code>
                            <span class="badge {{ $template->category_badge_class }} font-size-12">
                                {{ $template->category_name }}
                            </span>
                            @if ($template->is_active)
                                <span class="badge badge-soft-success font-size-12"><i
                                        class="icon-mdi-check-circle-outline me-1"></i>Active</span>
                            @else
                                <span class="badge badge-soft-warning font-size-12"><i
                                        class="icon-mdi-cancel me-1"></i>Inactive</span>
                            @endif
                        </div>
                        @if ($template->description)
                            <p class="text-muted font-size-13 mb-0 mt-1">{{ $template->description }}</p>
                        @endif
                    </div>

                    @if ($template->updater || $template->updated_at)
                        <div class="text-md-end text-muted font-size-12">
                            <div>Last updated: <strong>{{ $template->updated_at->diffForHumans() }}</strong></div>
                            @if ($template->updater)
                                <div>By: <strong>{{ $template->updater->name }}</strong></div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Main Edit Row --}}
        <div class="row g-4">

            {{-- Left: Edit Form (7 cols on large screens) --}}
            <div class="col-lg-7">
                <form id="templateEditForm" method="POST"
                    action="{{ route('admin.email-templates.update', $template->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="card editor-card overflow-hidden">
                        <div class="card-header bg-white border-bottom py-3">
                            <h5 class="card-title fw-bold mb-0 font-size-15" style="color: #0f172a;">
                                <i class="icon-mdi-file-document-outline text-primary me-1"></i> Template Content
                            </h5>
                        </div>

                        <div class="card-body p-3 p-md-4">
                            {{-- Template Title & Category Row --}}
                            <div class="row g-3 mb-3">
                                <div class="col-md-8">
                                    <label for="inputName" class="form-label fw-bold font-size-13 text-dark">
                                        Display Name <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" id="inputName" name="name" class="form-control"
                                        value="{{ old('name', $template->name) }}" required>
                                </div>
                                <div class="col-md-4">
                                    <label for="selectCategory"
                                        class="form-label fw-bold font-size-13 text-dark">Category</label>
                                    <select id="selectCategory" name="category" class="form-select">
                                        @foreach (\App\Models\EmailTemplate::CATEGORIES as $catKey => $catLabel)
                                            <option value="{{ $catKey }}"
                                                {{ old('category', $template->category) === $catKey ? 'selected' : '' }}>
                                                {{ $catLabel }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            {{-- Subject Line --}}
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label for="inputSubject" class="form-label fw-bold font-size-13 text-dark mb-0">
                                        Email Subject Line <span class="text-danger">*</span>
                                    </label>
                                    <span class="text-muted font-size-11">Supports dynamic variables e.g.
                                        {<span>customer_name</span>}</span>
                                </div>
                                <input type="text" id="inputSubject" name="subject" class="form-control fw-medium"
                                    value="{{ old('subject', $template->subject) }}" required>

                                {{-- Dynamic Variable Buttons --}}
                                <div class="mt-2 d-flex flex-wrap align-items-center gap-1">
                                    @php
                                        $rawVars = $template->variables_list ?? [];
                                        $allVars = [];
                                        $seenKeys = [];
                                        foreach ($rawVars as $v) {
                                            $k = trim(strtolower($v['key'] ?? ''));
                                            if ($k !== '' && !isset($seenKeys[$k])) {
                                                $seenKeys[$k] = true;
                                                $allVars[] = $v;
                                            }
                                        }
                                        if (!isset($seenKeys['app_name'])) {
                                            $seenKeys['app_name'] = true;
                                            $allVars[] = [
                                                'key' => 'app_name',
                                                'description' => 'Application / Company Name',
                                                'example' => config('app.name', 'Cancard'),
                                            ];
                                        }
                                        if (!isset($seenKeys['year'])) {
                                            $seenKeys['year'] = true;
                                            $allVars[] = [
                                                'key' => 'year',
                                                'description' => 'Current Calendar Year',
                                                'example' => date('Y'),
                                            ];
                                        }
                                    @endphp
                                    @foreach ($allVars as $var)
                                        @php
                                            $varKey = trim($var['key'] ?? '');
                                            $tip =
                                                ($var['description'] ?? '') .
                                                (!empty($var['example']) ? ' (Sample: ' . $var['example'] . ')' : '');
                                        @endphp
                                        <button type="button" class="var-btn font-size-11"
                                            data-var="{{ '{' . $varKey . '}' }}" data-bs-toggle="tooltip"
                                            data-bs-container="body" data-bs-placement="top" data-bs-trigger="hover focus"
                                            title="{{ $tip ?: '{' . $varKey . '}' }}">
                                            { {{ $varKey }} }
                                        </button>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Content / Body Editor --}}
                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label for="textContent" class="form-label fw-bold font-size-13 text-dark mb-0">
                                        Email Message Body (HTML / Text) <span class="text-danger">*</span>
                                    </label>
                                    <span class="text-muted font-size-11">Styled via master responsive email layout</span>
                                </div>

                                {{-- Editor Toolbar --}}
                                <div class="editor-toolbar">
                                    <button type="button" class="btn-tool" onclick="wrapSelection('<strong>', '</strong>')"
                                        title="Bold">
                                        <strong>B</strong>
                                    </button>
                                    <button type="button" class="btn-tool" onclick="wrapSelection('<em>', '</em>')"
                                        title="Italic">
                                        <em>I</em>
                                    </button>
                                    <button type="button" class="btn-tool" onclick="wrapSelection('<code>', '</code>')"
                                        title="Code">
                                        &lt;/&gt;
                                    </button>
                                    <button type="button" class="btn-tool" onclick="wrapSelection('<h2>', '</h2>')"
                                        title="Heading 2">
                                        H2
                                    </button>
                                    <button type="button" class="btn-tool" onclick="wrapSelection('<p>', '</p>')"
                                        title="Paragraph">
                                        P
                                    </button>
                                    <button type="button" class="btn-tool" onclick="insertPanelSnippet()"
                                        title="Insert Callout Panel">
                                        <i class="icon-mdi-text-box-outline"></i> Callout Panel
                                    </button>
                                    <button type="button" class="btn-tool" onclick="insertButtonSnippet()"
                                        title="Insert Primary Action Button">
                                        <i class="icon-mdi-open-in-new"></i> CTA Button
                                    </button>
                                    <div class="ms-auto">
                                        <button type="button" class="btn-tool text-primary fw-medium"
                                            id="btnRefreshPreview">
                                            <i class="icon-mdi-refresh me-1"></i> Update Preview
                                        </button>
                                    </div>
                                </div>

                                {{-- Textarea --}}
                                <textarea id="textContent" name="content" rows="6" class="form-control editor-textarea rounded-top-0"
                                    required>{{ old('content', $template->content) }}</textarea>

                                <div class="form-text font-size-12 d-flex justify-content-between align-items-center mt-1">
                                    <span>Variables like <code>{<span>customer_name</span>}</code> or
                                        <code>&#123;&#123;customer_name&#125;&#125;</code> will be dynamically replaced when
                                        sent.</span>
                                    <span>HTML tags &amp; inline CSS supported.</span>
                                </div>
                            </div>

                            {{-- Active Switch & Description --}}
                            <div class="p-3 bg-light border mb-3">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" type="checkbox" role="switch" id="switchIsActive"
                                        name="is_active" value="1"
                                        {{ old('is_active', $template->is_active) ? 'checked' : '' }}>
                                    <label class="form-check-label fw-bold font-size-13 text-dark ms-1"
                                        for="switchIsActive">
                                        Enable this email notification
                                    </label>
                                </div>
                                <p class="font-size-12 text-muted mb-0">
                                    When disabled, system will skip sending this notification or use the hardcoded fallback.
                                </p>
                            </div>

                            {{-- Description textarea --}}
                            <div class="mb-3">
                                <label for="inputDesc" class="form-label font-size-12 fw-medium text-muted">Admin
                                    Description / Internal Notes</label>
                                <input type="text" id="inputDesc" name="description"
                                    class="form-control font-size-13"
                                    value="{{ old('description', $template->description) }}"
                                    placeholder="When is this email sent and who receives it?">
                            </div>

                        </div>

                        {{-- Form Footer Actions --}}
                        <div
                            class="card-footer bg-light border-top p-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div class="d-flex align-items-center gap-2">
                                <a href="{{ route('admin.email-templates.index') }}" class="btn btn-secondary">
                                    Cancel
                                </a>
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="icon-mdi-content-save-outline me-1"></i> Save Changes
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            {{-- Right: Live Preview (5 cols) --}}
            <div class="col-lg-5">
                <div class="d-flex flex-column gap-4 sticky-top" style="top: 20px;">

                    {{-- Live Preview Card --}}
                    <div class="card editor-card">
                        <div
                            class="card-header bg-white border-bottom py-2 d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center gap-2">
                                <h6 class="card-title fw-bold mb-0 font-size-14" style="color: #0f172a;">
                                    <i class="icon-mdi-eye-outline text-primary me-1"></i> Rendered Preview
                                </h6>
                                <span class="badge bg-light text-muted border font-size-10"
                                    id="previewStatusBadge">Synced</span>
                            </div>
                            <div class="btn-group btn-group-sm">
                                <button type="button" class="btn btn-outline-secondary active" id="btnViewDesktop"
                                    title="Desktop View">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" style="vertical-align: -2px;">
                                        <rect x="2" y="3" width="20" height="14" rx="2" ry="2">
                                        </rect>
                                        <line x1="8" y1="21" x2="16" y2="21"></line>
                                        <line x1="12" y1="17" x2="12" y2="21"></line>
                                    </svg>
                                </button>
                                <button type="button" class="btn btn-outline-secondary" id="btnViewMobile"
                                    title="Mobile View">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" style="vertical-align: -2px;">
                                        <rect x="5" y="2" width="14" height="20" rx="2" ry="2">
                                        </rect>
                                        <line x1="12" y1="18" x2="12.01" y2="18"></line>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div class="card-body p-2 bg-light">
                            <div class="bg-white p-2 border mb-2 font-size-12">
                                <span class="text-muted fw-bold">Subject:</span>
                                <span id="previewLiveSubject"
                                    class="text-dark fw-medium ms-1">{{ $initialPreview['subject'] }}</span>
                            </div>
                            <iframe id="livePreviewIframe" class="preview-frame" frameborder="0"></iframe>
                        </div>
                    </div>

                </div>
            </div>

        </div>

    </div>

    {{-- ═══ Send Test Modal ══════════════════════════════════════════════════ --}}
    <div class="modal fade" id="testEmailModal" tabindex="-1" aria-labelledby="testEmailModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-light">
                    <div class="d-flex align-items-center gap-2">
                        <i class="icon-mdi-send text-primary font-size-18"></i>
                        <h6 class="modal-title fw-bold mb-0" id="testEmailModalLabel">Send Test Email</h6>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="testEmailForm">
                    @csrf
                    <div class="modal-body py-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold font-size-13 text-dark">Template</label>
                            <input type="text" class="form-control bg-light" value="{{ $template->name }}" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="testRecipientEmail" class="form-label fw-bold font-size-13 text-dark">Recipient
                                Email Address <span class="text-danger">*</span></label>
                            <input type="email" id="testRecipientEmail" name="test_email" class="form-control"
                                value="{{ auth()->guard('admin')->user()->email ?? '' }}" required
                                placeholder="admin@cancard.com">
                            <div class="form-text font-size-12">Sends the email with current content and sample variables.
                            </div>
                        </div>
                        <div id="testEmailAlert" class="alert d-none font-size-13 mb-0"></div>
                    </div>
                    <div class="modal-footer bg-light py-2">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" id="btnSubmitTest" class="btn btn-primary btn-sm px-3">
                            <i class="icon-mdi-send me-1"></i> Send Now
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
                '{{ csrf_token() }}';
            const templateId = {{ $template->id }};
            const inputSubject = document.getElementById('inputSubject');
            const textContent = document.getElementById('textContent');
            const livePreviewIframe = document.getElementById('livePreviewIframe');
            const previewLiveSubject = document.getElementById('previewLiveSubject');
            const previewStatusBadge = document.getElementById('previewStatusBadge');

            // Load initial preview
            function setIframeContent(html) {
                const doc = livePreviewIframe.contentWindow.document;
                doc.open();
                doc.write(html);
                doc.close();
            }
            setIframeContent(@json($initialPreview['html']));

            // ═══ Cursor & Focus Tracking ═══
            let lastActiveField = textContent; // Default to body textarea
            let lastSubjectCursor = {
                start: inputSubject.value.length,
                end: inputSubject.value.length
            };
            let lastBodyCursor = {
                start: textContent.value.length,
                end: textContent.value.length
            };

            function recordCursor(field) {
                if (!field) return;
                if (field === inputSubject) {
                    lastActiveField = inputSubject;
                    if (typeof field.selectionStart === 'number') {
                        lastSubjectCursor = {
                            start: field.selectionStart,
                            end: field.selectionEnd
                        };
                    }
                } else if (field === textContent) {
                    lastActiveField = textContent;
                    if (typeof field.selectionStart === 'number') {
                        lastBodyCursor = {
                            start: field.selectionStart,
                            end: field.selectionEnd
                        };
                    }
                }
            }

            ['focus', 'click', 'keyup', 'select', 'input'].forEach(function(evt) {
                inputSubject.addEventListener(evt, function() {
                    recordCursor(inputSubject);
                });
                textContent.addEventListener(evt, function() {
                    recordCursor(textContent);
                });
            });

            window.insertVariableAtCursor = function(variableTag) {
                // Target is activeElement if it's subject/body, otherwise last recorded active field
                let target = (document.activeElement === inputSubject || document.activeElement ===
                        textContent) ?
                    document.activeElement :
                    (lastActiveField || textContent);

                const savedPos = (target === inputSubject) ? lastSubjectCursor : lastBodyCursor;
                let start = (typeof target.selectionStart === 'number' && document.activeElement === target) ?
                    target.selectionStart :
                    savedPos.start;
                let end = (typeof target.selectionEnd === 'number' && document.activeElement === target) ?
                    target.selectionEnd :
                    savedPos.end;

                if (typeof start !== 'number' || start < 0) {
                    start = end = target.value.length;
                }

                const currentVal = target.value;
                const before = currentVal.substring(0, start);
                const after = currentVal.substring(end, currentVal.length);

                target.value = before + variableTag + after;
                const newPos = start + variableTag.length;
                target.selectionStart = target.selectionEnd = newPos;
                target.focus();

                recordCursor(target);

                // Notify input listeners and update preview
                target.dispatchEvent(new Event('input', {
                    bubbles: true
                }));
                updateLivePreview();
            };

            // Initialize tooltips with container: body so they are positioned correctly on screen
            function initTooltips() {
                if (window.bootstrap && bootstrap.Tooltip) {
                    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function(el) {
                        try {
                            const inst = bootstrap.Tooltip.getInstance(el);
                            if (inst) {
                                inst.dispose();
                            }
                        } catch (e) {}
                        new bootstrap.Tooltip(el, {
                            container: 'body',
                            placement: 'top',
                            boundary: 'window',
                            trigger: 'hover focus'
                        });
                    });
                } else if (window.jQuery && typeof $.fn.tooltip === 'function') {
                    $('[data-bs-toggle="tooltip"]').tooltip('dispose').tooltip({
                        container: 'body',
                        placement: 'top'
                    });
                }
            }
            initTooltips();
            setTimeout(initTooltips, 200);

            // Variable buttons: prevent focus stealing on mousedown and insert variable at cursor
            document.querySelectorAll('.var-btn').forEach(function(btn) {
                btn.addEventListener('mousedown', function(e) {
                    // Prevent button click from blurring active subject or body input
                    e.preventDefault();
                });
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    const tag = this.getAttribute('data-var');
                    if (tag) {
                        if (window.bootstrap && bootstrap.Tooltip) {
                            const tip = bootstrap.Tooltip.getInstance(this);
                            if (tip) {
                                tip.hide();
                            }
                        }
                        window.insertVariableAtCursor(tag);
                    }
                });
            });

            // Debounced Preview Updater
            let previewTimeout = null;

            function updateLivePreview() {
                previewStatusBadge.textContent = 'Updating...';
                previewStatusBadge.className = 'badge bg-warning text-dark font-size-10';

                fetch("{{ url('admin/email-templates') }}/" + templateId + "/preview", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            subject: inputSubject.value,
                            content: textContent.value
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            previewLiveSubject.textContent = data.subject;
                            setIframeContent(data.html);
                            previewStatusBadge.textContent = 'Synced';
                            previewStatusBadge.className = 'badge bg-light text-muted border font-size-10';
                        }
                    })
                    .catch(() => {
                        previewStatusBadge.textContent = 'Preview error';
                        previewStatusBadge.className = 'badge bg-danger text-white font-size-10';
                    });
            }

            // Auto-update on typing with 500ms debounce
            textContent.addEventListener('input', function() {
                clearTimeout(previewTimeout);
                previewTimeout = setTimeout(updateLivePreview, 500);
            });
            inputSubject.addEventListener('input', function() {
                clearTimeout(previewTimeout);
                previewTimeout = setTimeout(updateLivePreview, 500);
            });

            document.getElementById('btnRefreshPreview').addEventListener('click', updateLivePreview);

            // Desktop / Mobile Preview Switcher
            document.getElementById('btnViewDesktop').addEventListener('click', function() {
                this.classList.add('active');
                document.getElementById('btnViewMobile').classList.remove('active');
                livePreviewIframe.classList.remove('mobile');
            });
            document.getElementById('btnViewMobile').addEventListener('click', function() {
                this.classList.add('active');
                document.getElementById('btnViewDesktop').classList.remove('active');
                livePreviewIframe.classList.add('mobile');
            });

            // ═══ Insertion Helpers ═══
            window.insertAtCursor = function(text) {
                const el = textContent;
                const start = el.selectionStart;
                const end = el.selectionEnd;
                const before = el.value.substring(0, start);
                const after = el.value.substring(end, el.value.length);
                el.value = before + text + after;
                el.selectionStart = el.selectionEnd = start + text.length;
                el.focus();
                updateLivePreview();
            };

            window.insertIntoSubject = function(tag) {
                window.insertVariableAtCursor(tag);
            };

            window.copyVarTag = function(tag) {
                navigator.clipboard.writeText(tag).then(() => {
                    if (window.toastr) {
                        toastr.info('Copied ' + tag + ' to clipboard!');
                    }
                });
            };

            window.wrapSelection = function(openTag, closeTag) {
                const el = textContent;
                const start = el.selectionStart;
                const end = el.selectionEnd;
                const selected = el.value.substring(start, end) || 'text';
                const before = el.value.substring(0, start);
                const after = el.value.substring(end, el.value.length);
                el.value = before + openTag + selected + closeTag + after;
                el.selectionStart = start + openTag.length;
                el.selectionEnd = start + openTag.length + selected.length;
                el.focus();
                updateLivePreview();
            };

            window.insertPanelSnippet = function() {
                insertAtCursor(
                    '\n<div class="panel">\n    <p style="margin: 0 0 6px 0;"><strong>Important Notice:</strong></p>\n    <p style="margin: 0;">Add your callout text here.</p>\n</div>\n'
                );
            };

            window.insertButtonSnippet = function() {
                insertAtCursor(
                    '\n<p style="text-align: center; margin: 24px 0;">\n    <a href="{login_url}" class="btn-primary">Button Label</a>\n</p>\n'
                );
            };

            // ═══ Revert to Default ═══
            const btnResetDefault = document.getElementById('btnResetDefault');
            if (btnResetDefault) {
                btnResetDefault.addEventListener('click', function() {
                    if (!confirm(
                            'Are you sure you want to revert this template to its original default subject and body? Any customized changes will be overwritten.'
                        )) {
                        return;
                    }

                    fetch("{{ url('admin/email-templates') }}/" + templateId + "/reset", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json'
                            }
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                inputSubject.value = data.subject;
                                textContent.value = data.content;
                                updateLivePreview();
                                if (window.toastr) toastr.success(data.message);
                            }
                        });
                });
            }

            // ═══ Send Test Modal ═══
            const testModalEl = document.getElementById('testEmailModal');
            const testModal = new bootstrap.Modal(testModalEl);
            const testForm = document.getElementById('testEmailForm');
            const btnSubmitTest = document.getElementById('btnSubmitTest');
            const testAlert = document.getElementById('testEmailAlert');

            document.getElementById('btnOpenTestModal').addEventListener('click', function() {
                testAlert.className = 'alert d-none';
                testAlert.textContent = '';
                testModal.show();
            });

            testForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const email = document.getElementById('testRecipientEmail').value;

                btnSubmitTest.disabled = true;
                btnSubmitTest.innerHTML =
                    '<span class="spinner-border spinner-border-sm me-1"></span> Sending...';
                testAlert.className = 'alert d-none';

                fetch("{{ url('admin/email-templates') }}/" + templateId + "/send-test", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            test_email: email,
                            subject: inputSubject.value,
                            content: textContent.value
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        btnSubmitTest.disabled = false;
                        btnSubmitTest.innerHTML = '<i class="icon-mdi-send me-1"></i> Send Now';
                        if (data.success) {
                            testAlert.className = 'alert alert-success font-size-13 mb-0';
                            testAlert.textContent = data.message;
                            if (window.toastr) toastr.success(data.message);
                            setTimeout(() => {
                                testModal.hide();
                            }, 1500);
                        } else {
                            testAlert.className = 'alert alert-danger font-size-13 mb-0';
                            testAlert.textContent = data.message || 'Failed to send test email.';
                        }
                    })
                    .catch(err => {
                        btnSubmitTest.disabled = false;
                        btnSubmitTest.innerHTML = '<i class="icon-mdi-send me-1"></i> Send Now';
                        testAlert.className = 'alert alert-danger font-size-13 mb-0';
                        testAlert.textContent = 'Server error while sending email.';
                    });
            });
        });
    </script>
@endpush
