@extends('admin.adminmaster')

@section('title', 'Email Templates')

@push('styles')
    <style>
        .badge-soft-purple {
            background-color: #f3e8ff;
            color: #7e22ce;
        }
    </style>
@endpush

@section('admincontent')

    <div class="container-fluid">

        {{-- Page Title & Subheading --}}
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <div>
                        <h4 class="mb-1 font-size-18">Email Templates</h4>
                        <p class="text-muted mb-0 font-size-13">Customize email notification texts, subjects, and dynamic
                            variable tags.</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Main Table Card --}}
        <div class="row">
            <div class="col-12">

                <div class="card">
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label">Category</label>
                                <select class="form-select" id="category-filter">
                                    <option value="all">All Categories</option>
                                    @foreach ($categories as $catKey => $catLabel)
                                        <option value="{{ $catKey }}"
                                            {{ isset($category) && $category === $catKey ? 'selected' : '' }}>
                                            {{ $catLabel }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Status</label>
                                <select class="form-select" id="status-filter">
                                    <option value="all">All Status</option>
                                    <option value="active" {{ isset($status) && $status === 'active' ? 'selected' : '' }}>
                                        Active</option>
                                    <option value="inactive"
                                        {{ isset($status) && $status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Search</label>
                                <input type="text" class="form-control" id="search-input" value="{{ $search ?? '' }}"
                                    placeholder="Search templates...">
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="button" class="btn btn-primary px-4 me-2" id="filter-btn">Filter</button>
                                <button type="button" class="btn btn-secondary px-4" id="reset-filters">Reset</button>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table id="template-datatable" class="table table-bordered dt-responsive nowrap w-100">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Subject</th>
                                        <th>Category</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (isset($templates))
                                        @foreach ($templates as $template)
                                            <tr>
                                                <td>
                                                    <div class="d-flex flex-column">
                                                        <a href="{{ route('admin.email-templates.edit', $template->id) }}"
                                                            class="fw-bold text-dark text-decoration-none font-size-14">
                                                            {{ $template->name }}
                                                        </a>
                                                        <div class="d-flex align-items-center gap-2 mt-1">
                                                            <code class="font-size-11 text-muted"
                                                                style="background: #f1f5f9; padding: 1px 5px; border-radius: 3px;">
                                                                {{ $template->code }}
                                                            </code>
                                                            @if (!empty($template->default_content) && $template->content !== $template->default_content)
                                                                <span
                                                                    class="badge badge-soft-info text-primary font-size-10"
                                                                    title="Custom text modified by admin">
                                                                    <i class="icon-mdi-pencil me-1"></i>Customized
                                                                </span>
                                                            @endif
                                                        </div>
                                                        @if ($template->description)
                                                            <p class="text-muted font-size-12 mb-0 mt-1 line-clamp-1"
                                                                title="{{ $template->description }}">
                                                                {{ Str::limit($template->description, 75) }}
                                                            </p>
                                                        @endif
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="font-size-13 fw-medium text-dark">
                                                        {{ $template->subject }}
                                                    </div>
                                                </td>
                                                <td>
                                                    <span
                                                        class="badge {{ $template->category_badge_class }} font-size-12 px-2 py-1">
                                                        {{ $template->category_name }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="form-check form-switch d-inline-block">
                                                        <input class="form-check-input status-toggle" type="checkbox"
                                                            role="switch" data-id="{{ $template->id }}"
                                                            {{ $template->is_active ? 'checked' : '' }}
                                                            title="Toggle active status">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="btn-group btn-group-sm">
                                                        <button type="button" class="btn btn-outline-secondary btn-preview"
                                                            data-id="{{ $template->id }}"
                                                            data-name="{{ $template->name }}" title="Quick Preview">
                                                            <i class="icon-mdi-eye-outline"></i>
                                                        </button>
                                                        <button type="button"
                                                            class="btn btn-outline-secondary btn-send-test"
                                                            data-id="{{ $template->id }}"
                                                            data-name="{{ $template->name }}" title="Send Test Email">
                                                            <i class="icon-mdi-send"></i>
                                                        </button>
                                                        <a href="{{ route('admin.email-templates.edit', $template->id) }}"
                                                            class="btn btn-primary px-2" title="Edit Template">
                                                            <i class="icon-mdi-pencil-outline me-1"></i> Edit
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Modals --}}
                    @include('partials.backend.email_template_modals')
                </div>

            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        const templateTable = {
            table: null,

            init() {
                this.initTable();
                this.bindEvents();
            },

            initTable() {
                this.table = $('#template-datatable').DataTable({
                    processing: true,
                    serverSide: true,
                    deferLoading: {{ isset($templates) ? $templates->total() : 0 }},
                    ajax: {
                        url: "{{ route('admin.email-templates.index') }}",
                        data: d => {
                            d.category = $('#category-filter').val();
                            d.status = $('#status-filter').val();
                            d.search_custom = $('#search-input').val();
                        }
                    },
                    columns: [{
                            data: 'name',
                            name: 'name'
                        },
                        {
                            data: 'subject',
                            name: 'subject'
                        },
                        {
                            data: 'category',
                            name: 'category'
                        },
                        {
                            data: 'status',
                            name: 'status',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'actions',
                            name: 'actions',
                            orderable: false,
                            searchable: false
                        }
                    ],
                    order: [
                        [0, 'asc']
                    ],
                    pageLength: {{ config('app.pagination_size', 20) }},
                    responsive: true,
                    language: {
                        paginate: {
                            previous: "<i class='icon-mdi-chevron-left'>",
                            next: "<i class='icon-mdi-chevron-right'>"
                        }
                    },
                    drawCallback() {
                        $('.dataTables_paginate > .pagination').addClass('pagination-rounded');
                    }
                });
            },

            bindEvents() {
                $('#filter-btn').on('click', () => this.table.draw());

                $('#reset-filters').on('click', () => {
                    $('#category-filter').val('all');
                    $('#status-filter').val('all');
                    $('#search-input').val('');
                    this.table.search('').draw();
                });

                $('#search-input').on('keyup', e => {
                    this.table.search(e.target.value).draw();
                });

                $('#category-filter, #status-filter').on('change', () => {
                    this.table.draw();
                });
            }
        };

        $(function() {
            templateTable.init();

            const csrfToken = $('meta[name="csrf-token"]').attr('content') || '{{ csrf_token() }}';

            // Toggle active/inactive status with Swal confirmation
            $(document).on('change', '.status-toggle', function() {
                const toggle = $(this);
                const templateId = toggle.data('id');
                const isChecked = toggle.is(':checked');
                const newStatus = isChecked ? 'Active' : 'Inactive';

                // Revert switch position immediately until user confirms
                toggle.prop('checked', !isChecked);

                Swal.fire({
                    title: 'Change Status?',
                    text: `Are you sure you want to set this template to ${newStatus}?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: isChecked ? '#34c38f' : '#f46a6a',
                    cancelButtonColor: '#74788d',
                    confirmButtonText: `Yes, make it ${newStatus}!`,
                    cancelButtonText: 'Cancel'
                }).then(result => {
                    if (!result.isConfirmed) {
                        return;
                    }

                    $.ajax({
                        url: "{{ url('admin/email-templates') }}/" + templateId +
                            "/toggle-status",
                        type: 'PATCH',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken
                        },
                        success(res) {
                            if (res.success) {
                                toggle.prop('checked', isChecked);
                                toastr.success(res.message);
                            } else {
                                toggle.prop('checked', !isChecked);
                                toastr.error(res.message || 'Failed to update status.');
                            }
                        },
                        error(xhr) {
                            toggle.prop('checked', !isChecked);
                            toastr.error(xhr.responseJSON?.message ||
                                'Network error updating status.');
                        }
                    });
                });
            });

            // Quick preview modal
            $(document).on('click', '.btn-preview', function() {
                const templateId = $(this).data('id');
                const templateName = $(this).data('name');

                $('#previewModalLabel').text(templateName + ' - Preview');
                $('#previewSubjectText').text('Loading...');
                $('#previewIframe').addClass('d-none');
                $('#previewLoading').removeClass('d-none');
                $('#previewModal').modal('show');

                $.ajax({
                    url: "{{ url('admin/email-templates') }}/" + templateId + "/preview",
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    contentType: 'application/json',
                    data: JSON.stringify({}),
                    success(data) {
                        $('#previewLoading').addClass('d-none');
                        $('#previewIframe').removeClass('d-none');
                        $('#previewSubjectText').text('Subject: ' + data.subject);

                        const iframeDoc = document.getElementById('previewIframe').contentWindow
                            .document;
                        iframeDoc.open();
                        iframeDoc.write(data.html);
                        iframeDoc.close();
                    },
                    error() {
                        $('#previewLoading').html(
                            '<div class="alert alert-danger font-size-13 m-3">Failed to load preview.</div>'
                        );
                    }
                });
            });

            // Send test email modal
            $(document).on('click', '.btn-send-test', function() {
                $('#testTemplateId').val($(this).data('id'));
                $('#testTemplateName').val($(this).data('name'));
                $('#testEmailAlert').addClass('d-none').text('');
                $('#testEmailModal').modal('show');
            });

            $('#testEmailForm').on('submit', function(e) {
                e.preventDefault();
                const templateId = $('#testTemplateId').val();
                const email = $('#testRecipientEmail').val();
                const submitBtn = $('#btnSubmitTest');
                const alertBox = $('#testEmailAlert');

                submitBtn.prop('disabled', true).html(
                    '<span class="spinner-border spinner-border-sm me-1"></span> Sending...');
                alertBox.addClass('d-none').text('');

                $.ajax({
                    url: "{{ url('admin/email-templates') }}/" + templateId + "/send-test",
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    contentType: 'application/json',
                    data: JSON.stringify({
                        test_email: email
                    }),
                    success(res) {
                        submitBtn.prop('disabled', false).html(
                            '<i class="icon-mdi-send me-1"></i> Send Now');
                        if (res.success) {
                            alertBox.removeClass('d-none alert-danger').addClass(
                                'alert alert-success').text(res.message);
                            toastr.success(res.message);
                            setTimeout(() => {
                                $('#testEmailModal').modal('hide');
                            }, 1500);
                        } else {
                            alertBox.removeClass('d-none alert-success').addClass(
                                'alert alert-danger').text(res.message ||
                                'Failed to send test email.');
                        }
                    },
                    error(xhr) {
                        submitBtn.prop('disabled', false).html(
                            '<i class="icon-mdi-send me-1"></i> Send Now');
                        alertBox.removeClass('d-none alert-success').addClass('alert alert-danger')
                            .text(xhr.responseJSON?.message || 'Server error while sending email.');
                    }
                });
            });

            $('#testEmailModal').on('hidden.bs.modal', function() {
                $('#testEmailAlert').addClass('d-none').text('');
            });
        });
    </script>
@endpush
