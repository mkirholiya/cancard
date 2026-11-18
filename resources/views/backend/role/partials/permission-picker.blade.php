{{--
  Expects: $permissionGroups (array resource => [ action => Permission ]), $totalPermissions (int)
  Optional: $selectedPermissionIds (iterable of ids)
--}}
@php
    $selectedIds = isset($selectedPermissionIds)
        ? collect($selectedPermissionIds)->map(function ($id) { return (int) $id; })->all()
        : [];

    $sections = [
        ['title' => 'Dashboard', 'icon' => 'icon-mdi-view-dashboard-outline', 'modules' => [
            'dashboard' => 'Dashboard',
        ]],
        ['title' => 'Products & taxonomy', 'icon' => 'icon-mdi-sitemap', 'modules' => [
            'products' => 'All products',
            'productcategories' => 'Categories',
            'applications' => 'Applications',
            'product-pricing' => 'Pricing import',
        ]],
        ['title' => 'Customers', 'icon' => 'icon-mdi-account-group-outline', 'modules' => [
            'customers' => 'All customers',
            'credit-approvals' => 'Credit Approvals',
            'customertype' => 'Customer types',
            'customer-import' => 'Customer import',
            'customer-pricing' => 'Customer price import',
        ]],
        ['title' => 'Service Tickets', 'icon' => 'icon-mdi-tools', 'modules' => [
            'service-tickets' => 'Service Tickets',
        ]],
        ['title' => 'Orders', 'icon' => 'icon-mdi-cart-outline', 'modules' => [
            'orders' => 'All orders',
            'refunds' => 'Refunds',
        ]],
        ['title' => 'Quotes', 'icon' => 'icon-mdi-file-document-outline', 'modules' => ['quotes' => 'Quotes']],
        ['title' => 'Promo codes', 'icon' => 'icon-mdi-ticket-percent-outline', 'modules' => ['coupons' => 'Promo codes']],
        ['title' => 'Brochure requests', 'icon' => 'icon-mdi-file-document-outline', 'modules' => ['brochure-requests' => 'Brochure requests']],
        ['title' => 'Blog', 'icon' => 'icon-mdi-newspaper-variant-outline', 'modules' => [
            'blog' => 'Posts',
            'blogcategory' => 'Categories',
        ]],
        ['title' => 'Product requests', 'icon' => 'icon-mdi-lightbulb-on-outline', 'modules' => ['productadvice' => 'Product requests']],
        ['title' => 'Homepage sliders', 'icon' => 'icon-mdi-image-multiple-outline', 'modules' => ['homepage-sliders' => 'Homepage sliders']],
        ['title' => 'Reviews', 'icon' => 'icon-mdi-star-outline', 'modules' => ['reviews' => 'Reviews']],
        ['title' => 'Testimonials', 'icon' => 'icon-mdi-comment-quote-outline', 'modules' => ['testimonials' => 'Testimonials']],
        ['title' => 'Newsletter subscribers', 'icon' => 'icon-mdi-email-multiple-outline', 'modules' => ['subscribers' => 'Newsletter subscribers']],
        ['title' => 'Administrators', 'icon' => 'icon-mdi-account-cog-outline', 'modules' => ['admins' => 'Administrators']],
        ['title' => 'Roles & permissions', 'icon' => 'icon-mdi-shield-key-outline', 'modules' => [
            'roles' => 'Roles',
            'permissions' => 'Permissions',
        ]],
        ['title' => 'Settings', 'icon' => 'icon-mdi-cog-outline', 'modules' => [
            'currencies' => 'Currencies',
            'order-statuses' => 'Order statuses',
            'settings' => 'Application settings',
            'email-templates' => 'Email templates',
        ]],
        [ 'title' => 'Notifications', 'icon' => 'icon-mdi-bell-outline', 'modules' => [
            'notifications' => 'Notifications'
        ]],
    ];
    // A module key may be "resource@action,action" (only those) or "resource@!action" (all except those).
    $rowActions = function ($key) use ($permissionGroups) {
        $parts = explode('@', $key, 2);
        if (!isset($permissionGroups[$parts[0]])) { return []; }
        $acts = $permissionGroups[$parts[0]];
        if (!isset($parts[1]) || $parts[1] === '') { return $acts; }
        if ($parts[1][0] === '!') {
            return array_diff_key($acts, array_flip(explode(',', substr($parts[1], 1))));
        }
        return array_intersect_key($acts, array_flip(explode(',', $parts[1])));
    };

    // Anything not mapped above falls into an "Other" section so nothing is hidden.
    $mapped = [];
    foreach ($sections as $s) {
        foreach (array_keys($s['modules']) as $k) { $mapped[] = explode('@', $k)[0]; }
    }
    $leftover = [];
    foreach (array_keys($permissionGroups) as $k) {
        if (!in_array($k, $mapped, true)) {
            $leftover[$k] = $k === '_other' ? 'Other' : \Illuminate\Support\Str::title(str_replace(['-', '_'], ' ', $k));
        }
    }
    if (count($leftover)) {
        $sections[] = ['title' => 'Other', 'icon' => 'icon-mdi-dots-horizontal', 'modules' => $leftover];
    }

    $actionLabels = [
        'index' => 'View List', 'show' => 'View Details', 'create' => 'Create', 'edit' => 'Edit',
        'delete' => 'Delete', 'export' => 'Export', 'import' => 'Import', 'upload' => 'Upload',
        'reorder' => 'Reorder', 'reply' => 'Reply', 'status' => 'Change Status', 'assign' => 'Assign',
        'upload-attachment' => 'Upload Attachment',
    ];
    $actionWeights = [
        'index' => 1, 'show' => 2, 'create' => 3, 'edit' => 4, 'delete' => 5, 'export' => 6, 'import' => 7,
        'upload' => 8, 'reorder' => 9, 'reply' => 10, 'status' => 11, 'assign' => 12, 'upload-attachment' => 13,
    ];
@endphp

@once
    @push('styles')
        <style>
            .rp-summary { display:flex; flex-wrap:wrap; align-items:center; gap:1rem; justify-content:space-between; }
            .rp-progress { flex:1 1 220px; max-width:360px; }
            .rp-progress .progress { height:6px; border-radius:99px; background:#e9eef5; }
            .rp-progress .progress-bar { background:#005dab; transition:width .25s; }
            .rp-count { font-weight:700; color:#0f2a43; line-height:1; }
            .rp-count small { font-weight:500; color:#6c7a89; }
            .rp-toolbar { display:flex; flex-wrap:wrap; gap:.5rem; align-items:center; }
            .rp-search { position:relative; }
            .rp-search-icon { position:absolute; left:.8rem; top:50%; transform:translateY(-52%); font-size:1.15rem; color:#8394a6; pointer-events:none; }
            .rp-search .form-control { width:260px; max-width:100%; height:32px; padding-left:2rem; border:1px solid #d3dce8; border-radius:8px; background:#fff; transition:border-color .15s, box-shadow .15s; }
            .rp-search .form-control:focus { border-color:#005dab; box-shadow:0 0 0 .2rem rgba(0,93,171,.14); }
            .rp-btn { height:32px; padding:0 .8rem; border-radius:8px; font-weight:600; border:1px solid transparent; display:inline-flex; align-items:center; gap:.4rem; transition:all .15s; }
            .rp-btn-sm { height:24px; padding:0 .55rem; border-radius:8px; }
            .rp-btn-primary { background:#eaf3fb; color:#005dab; border-color:#c7def2; }
            .rp-btn-primary:hover { background:#005dab; color:#fff; border-color:#005dab; }
            .rp-btn-ghost { background:#fff; color:#4a5d70; border-color:#d3dce8; }
            .rp-btn-ghost:hover { background:#f1f5fa; color:#1e3347; }

            .rp-section { border:1px solid #e3e9f1; border-radius:12px; background:#fff; margin-bottom:.5rem; overflow:hidden; box-shadow:0 1px 2px rgba(16,42,67,.04); }
            .rp-section-head { display:flex; align-items:center; gap:.6rem; padding:.45rem .85rem; background:linear-gradient(180deg,#f8fafd,#f1f5fa); cursor:pointer; user-select:none; }
            .rp-section-icon { width:28px; height:28px; border-radius:8px; background:#005dab; color:#fff; display:flex; align-items:center; justify-content:center; font-size:1rem; flex-shrink:0; }
            .rp-section-title { font-weight:700; color:#0f2a43; margin:0; line-height:1.2; }
            .rp-section-sub { color:#6c7a89; }
            .rp-section-count { margin-left:auto; font-weight:700; padding:.12rem .5rem; border-radius:99px; background:#e8eef6; color:#41566b; }
            .rp-section-count.is-active { background:#dff3e6; color:#1b7a3d; }
            .rp-section-count.is-full { background:#005dab; color:#fff; }
            .rp-chevron { transition:transform .2s; color:#6c7a89; font-size:.8rem; }
            .rp-section.collapsed-state .rp-chevron { transform:rotate(-90deg); }
            .rp-section.collapsed-state .rp-section-body { display:none; }

            .rp-module { display:flex; flex-wrap:wrap; gap:.35rem 1rem; align-items:center; padding:.45rem .85rem; border-top:1px solid #edf1f6; }
            .rp-module:hover { background:#fafcff; }
            .rp-module-name { flex:0 0 190px; max-width:100%; }
            .rp-module-name strong { display:block; color:#1e3347; }
            .rp-module-name a { color:#005dab; cursor:pointer; text-decoration:none; }
            .rp-module-name a:hover { text-decoration:underline; }
            .rp-chips { flex:1 1 320px; display:flex; flex-wrap:wrap; gap:.3rem; }
            .rp-chip { position:relative; margin:0; cursor:pointer; }
            .rp-chip input { position:absolute; opacity:0; inset:0; width:100%; height:100%; cursor:pointer; margin:0; }
            .rp-chip span { display:inline-block; padding:.12rem .6rem; border:1px solid #d3dce8; border-radius:99px; color:#4a5d70; background:#fff; transition:all .15s; }
            .rp-chip:hover span { border-color:#005dab; color:#005dab; }
            .rp-chip input:checked + span { background:#005dab; border-color:#005dab; color:#fff; font-weight:600; box-shadow:0 1px 3px rgba(0,93,171,.35); }
            .rp-chip input:checked + span::before { content:'✓ '; }
            .rp-chip input:focus-visible + span { outline:2px solid #7fb4e0; outline-offset:2px; }
            .rp-empty { display:none; text-align:center; padding:1rem; color:#6c7a89; }
        </style>
    @endpush
@endonce

<div id="role-permission-picker">
    <div class="rp-summary mb-2">
        <div>
            <h5 class="mb-0 fw-bold">Permissions</h5>
            <div class="text-muted">Pick the menus and actions this role can use. Sections follow the admin sidebar.</div>
        </div>
        <div class="rp-progress">
            <div class="d-flex justify-content-between align-items-end mb-1">
                <span class="rp-count"><span id="permission-selected-count">0</span> <small>/ {{ (int) $totalPermissions }} selected</small></span>
            </div>
            <div class="progress"><div class="progress-bar" id="permission-progress" style="width:0%"></div></div>
        </div>
    </div>

    <div class="rp-toolbar mb-2">
        <input type="search" class="form-control" id="permission-module-filter" placeholder="Search menu or action…" autocomplete="off">
        <button type="button" class="btn rp-btn rp-btn-primary" id="permission-select-all">Select all</button>
        <button type="button" class="btn rp-btn rp-btn-ghost" id="permission-clear-all">Clear all</button>
        <button type="button" class="btn rp-btn rp-btn-ghost ms-auto" id="permission-toggle-sections">Expand all</button>
    </div>

    @foreach ($sections as $si => $section)
        @php
            $present = [];
            foreach ($section['modules'] as $resource => $label) {
                if (count($rowActions($resource))) { $present[$resource] = $label; }
            }
            $secTotal = 0;
            foreach (array_keys($present) as $r) { $secTotal += count($rowActions($r)); }
        @endphp
        @if (count($present))
            <div class="rp-section js-section collapsed-state" data-section="{{ $si }}">
                <div class="rp-section-head js-section-head">
                    <div class="rp-section-icon"><i class="{{ $section['icon'] }}" aria-hidden="true"></i></div>
                    <div>
                        <h6 class="rp-section-title">{{ $section['title'] }}</h6>
                        <div class="rp-section-sub text-muted">{{ count($present) > 1 ? count($present) . ' pages · ' : '' }}{{ $secTotal }} permissions</div>
                    </div>
                    <span class="rp-section-count js-section-count" data-total="{{ $secTotal }}">0 / {{ $secTotal }}</span>
                    <button type="button" class="btn rp-btn rp-btn-sm rp-btn-primary js-section-all">Select all</button>
                    <span class="rp-chevron">▼</span>
                </div>
                <div class="rp-section-body">
                    @foreach ($present as $resource => $label)
                        @php
                            $actions = $rowActions($resource);
                            $keys = array_keys($actions);
                            usort($keys, function ($a, $b) use ($actionWeights) {
                                $wa = isset($actionWeights[$a]) ? $actionWeights[$a] : 100;
                                $wb = isset($actionWeights[$b]) ? $actionWeights[$b] : 100;
                                return $wa === $wb ? strcmp($a, $b) : ($wa <=> $wb);
                            });
                            $slug = $resource === '_other' ? 'other' : \Illuminate\Support\Str::slug(str_replace('.', '-', $resource));
                            $filterText = strtolower($section['title'] . ' ' . $label . ' ' . $resource . ' ' . implode(' ', $keys));
                        @endphp
                        <div class="rp-module js-module" data-filter="{{ e($filterText) }}">
                            @if (count($present) > 1)<div class="rp-module-name">
                                <strong>{{ $label }}</strong>
                                <a class="js-module-all" data-group-slug="{{ $slug }}">Toggle all</a>
                            </div>@endif
                            <div class="rp-chips">
                                @foreach ($keys as $action)
                                    @php
                                        $permission = $actions[$action];
                                        $isChecked = in_array((int) $permission->id, $selectedIds, true);
                                        $actionName = isset($actionLabels[$action])
                                            ? $actionLabels[$action]
                                            : \Illuminate\Support\Str::title(str_replace('-', ' ', $action));
                                    @endphp
                                    <label class="rp-chip" title="{{ $permission->name }}">
                                        <input type="checkbox" class="js-perm-check" name="permissions[]"
                                               value="{{ $permission->id }}" id="perm-{{ $permission->id }}"
                                               data-group-slug="{{ $slug }}" {{ $isChecked ? 'checked' : '' }}>
                                        <span>{{ $actionName }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    @endforeach

    <div class="rp-empty" id="permission-empty">No menus match your search.</div>
</div>

@once
    @push('scripts')
        <script>
            $(function () {
                const $picker = $('#role-permission-picker');
                if (!$picker.length) return;

                function sync() {
                    const $all = $picker.find('.js-perm-check');
                    const total = $all.length;
                    const checked = $all.filter(':checked').length;
                    $('#permission-selected-count').text(checked);
                    $('#permission-progress').css('width', (total ? (checked / total * 100) : 0) + '%');

                    $picker.find('.js-section').each(function () {
                        const $s = $(this);
                        const t = $s.find('.js-perm-check').length;
                        const c = $s.find('.js-perm-check:checked').length;
                        $s.find('.js-section-count')
                            .text(c + ' / ' + t)
                            .toggleClass('is-active', c > 0 && c < t)
                            .toggleClass('is-full', t > 0 && c === t);
                        $s.find('.js-section-all').text(c === t ? 'Clear' : 'Select all');
                    });
                }

                $picker.on('change', '.js-perm-check', sync);

                $('#permission-select-all').on('click', function () { $picker.find('.js-perm-check').prop('checked', true); sync(); });
                $('#permission-clear-all').on('click', function () { $picker.find('.js-perm-check').prop('checked', false); sync(); });

                $picker.on('click', '.js-section-all', function (e) {
                    e.stopPropagation();
                    const $checks = $(this).closest('.js-section').find('.js-perm-check');
                    $checks.prop('checked', $checks.filter(':checked').length !== $checks.length);
                    sync();
                });

                $picker.on('click', '.js-module-all', function () {
                    const $checks = $(this).closest('.js-module').find('.js-perm-check');
                    $checks.prop('checked', $checks.filter(':checked').length !== $checks.length);
                    sync();
                });

                $picker.on('click', '.js-section-head', function () {
                    $(this).closest('.js-section').toggleClass('collapsed-state');
                });

                $('#permission-toggle-sections').on('click', function () {
                    const collapse = $(this).text().trim() === 'Collapse all';
                    $picker.find('.js-section').toggleClass('collapsed-state', collapse);
                    $(this).text(collapse ? 'Expand all' : 'Collapse all');
                });

                $('#permission-module-filter').on('input', function () {
                    const q = ($(this).val() || '').toLowerCase().trim();
                    let anyVisible = false;
                    $picker.find('.js-section').each(function () {
                        let vis = 0;
                        $(this).find('.js-module').each(function () {
                            const match = q === '' || ($(this).data('filter') || '').toString().indexOf(q) !== -1;
                            $(this).toggle(match);
                            if (match) vis++;
                        });
                        $(this).toggle(vis > 0);
                        if (q !== '' && vis > 0) $(this).removeClass('collapsed-state');
                        if (vis > 0) anyVisible = true;
                    });
                    $('#permission-empty').toggle(!anyVisible);
                });

                sync();
            });
        </script>
    @endpush
@endonce