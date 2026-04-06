{{--
  Expects: $permissionGroups (array resource => [ action => Permission ]), $totalPermissions (int)
  Optional: $selectedPermissionIds (iterable of ids)
--}}
@php
    $actionWeights = [
        'index' => 1, 'show' => 2, 'create' => 3, 'edit' => 4, 'delete' => 5,
        'export' => 6, 'import' => 7, 'upload' => 8, 'reorder' => 9,
    ];
    $selectedIds = isset($selectedPermissionIds)
        ? collect($selectedPermissionIds)->map(function ($id) { return (int) $id; })->all()
        : [];
@endphp

<div class="card rbac-picker mb-3" id="role-permission-picker">
    <div class="rbac-picker-toolbar">
        <div class="row g-2 align-items-center">
            <div class="col-lg-5">
                <label class="form-label mb-1" for="permission-module-filter">Find a module</label>
                <input type="search"
                       class="form-control"
                       id="permission-module-filter"
                       placeholder="Type to filter (e.g. orders, blog, products)…"
                       autocomplete="off">
            </div>
            <div class="col-lg-7">
                <label class="form-label mb-1 d-none d-lg-block">&nbsp;</label>
                <div class="d-flex flex-wrap align-items-center gap-2 justify-content-lg-end">
                    <button type="button" class="btn btn-sm btn-outline-primary" id="permission-select-all">
                        <i class="fas fa-check-double me-1"></i> Select all
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="permission-clear-all">
                        <i class="fas fa-times me-1"></i> Clear all
                    </button>
                    <span class="rbac-picker-count ms-lg-2">
                        <strong id="permission-selected-count">0</strong> of {{ (int) $totalPermissions }} selected
                    </span>
                </div>
            </div>
        </div>
    </div>
    <div class="rbac-picker-scroll border-top">
        <div class="accordion accordion-flush rbac-accordion" id="rolePermissionAccordion">
            @foreach ($permissionGroups as $resource => $actions)
                @php
                    $keys = array_keys($actions);
                    usort($keys, function ($a, $b) use ($actionWeights) {
                        $wa = $actionWeights[$a] ?? 100;
                        $wb = $actionWeights[$b] ?? 100;
                        if ($wa === $wb) {
                            return strcmp($a, $b);
                        }
                        return $wa <=> $wb;
                    });
                    $slug = $resource === '_other' ? 'other' : \Illuminate\Support\Str::slug(str_replace('.', '-', $resource));
                    $filterHaystack = strtolower($resource . ' ' . implode(' ', $keys));
                    $resourceLabel = $resource === '_other'
                        ? 'Other / non-standard keys'
                        : \Illuminate\Support\Str::title(str_replace(['-', '_'], ' ', $resource));
                @endphp
                <div class="accordion-item permission-module border-0 border-bottom"
                     data-filter="{{ e($filterHaystack) }}">
                    <div class="accordion-header" id="heading-{{ $slug }}">
                        <div class="d-flex align-items-stretch w-100">
                            <div class="rbac-module-check-wrap">
                                <input type="checkbox"
                                       class="form-check-input js-perm-group-toggle"
                                       data-group-slug="{{ $slug }}"
                                       title="Toggle all permissions in this module"
                                       aria-label="Select all permissions in {{ $resourceLabel }}">
                            </div>
                            <button class="accordion-button border-1 collapsed flex-grow-1 rounded-0 py-2 px-3"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#collapse-{{ $slug }}"
                                    aria-expanded="false"
                                    aria-controls="collapse-{{ $slug }}">
                                <span class="rbac-module-title text-truncate me-2">{{ $resourceLabel }}</span>
                                <span class="badge bg-secondary flex-shrink-0">{{ count($actions) }}</span>
                            </button>
                        </div>
                    </div>
                    <div id="collapse-{{ $slug }}"
                         class="accordion-collapse border-1 collapse"
                         aria-labelledby="heading-{{ $slug }}">
                        <div class="accordion-body">
                            <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-2">
                                @foreach ($keys as $action)
                                    @php $permission = $actions[$action]; @endphp
                                    <div class="col">
                                        <div class="rbac-perm-tile">
                                            <div class="form-check d-flex align-items-start gap-2 mb-0">
                                                <input class="form-check-input js-perm-check flex-shrink-0 mt-1"
                                                       type="checkbox"
                                                       name="permissions[]"
                                                       value="{{ $permission->id }}"
                                                       id="perm-{{ $permission->id }}"
                                                       data-group-slug="{{ $slug }}"
                                                       {{ in_array((int) $permission->id, $selectedIds, true) ? 'checked' : '' }}>
                                                <label class="form-check-label flex-grow-1 mb-0" for="perm-{{ $permission->id }}">
                                                    <span class="rbac-perm-action">{{ \Illuminate\Support\Str::title(str_replace('-', ' ', $action)) }}</span>
                                                    <span class="rbac-perm-key">{{ $permission->name }}</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

@once
    @push('scripts')
        <script>
            const RolePermissionPicker = {
                accordionEl: null,

                init() {
                    this.accordionEl = document.getElementById('rolePermissionAccordion');
                    if (!this.accordionEl) {
                        return;
                    }

                    $('#permission-module-filter').on('input', () => this.applyFilter());
                    $('#permission-select-all').on('click', () => this.setAll(true));
                    $('#permission-clear-all').on('click', () => this.setAll(false));

                    $(document).on('change', '.js-perm-group-toggle', (e) => {
                        const slug = $(e.target).data('group-slug');
                        const on = $(e.target).prop('checked');
                        $(`.js-perm-check[data-group-slug="${slug}"]`).prop('checked', on);
                        this.updateCounts();
                        this.syncGroupHeaders();
                    });

                    $(document).on('change', '.js-perm-check', () => {
                        this.updateCounts();
                        this.syncGroupHeaders();
                    });

                    $(document).on('click', '.js-perm-group-toggle', (e) => e.stopPropagation());

                    this.updateCounts();
                    this.syncGroupHeaders();
                },

                applyFilter() {
                    const q = ($('#permission-module-filter').val() || '').toLowerCase().trim();
                    $('.permission-module').each(function () {
                        const hay = ($(this).data('filter') || '').toString();
                        $(this).toggle(q === '' || hay.indexOf(q) !== -1);
                    });
                },

                setAll(checked) {
                    $('.js-perm-check').prop('checked', checked);
                    $('.js-perm-group-toggle').prop('checked', checked).prop('indeterminate', false);
                    this.updateCounts();
                },

                updateCounts() {
                    const n = $('.js-perm-check:checked').length;
                    $('#permission-selected-count').text(n);
                },

                syncGroupHeaders() {
                    $('.js-perm-group-toggle').each(function () {
                        const slug = $(this).data('group-slug');
                        const $items = $(`.js-perm-check[data-group-slug="${slug}"]`);
                        const total = $items.length;
                        const checked = $items.filter(':checked').length;
                        const el = this;
                        el.checked = total > 0 && checked === total;
                        el.indeterminate = checked > 0 && checked < total;
                    });
                }
            };

            $(() => RolePermissionPicker.init());
        </script>
    @endpush
@endonce
