<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\RoleRequest;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class RoleController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:admin.roles.index')->only(['index']);
        $this->middleware('permission:admin.roles.create')->only(['create', 'store']);
        $this->middleware('permission:admin.roles.edit')->only(['edit', 'update']);
        $this->middleware('permission:admin.roles.delete')->only(['destroy']);
    }

    public function index()
    {
        $roles = Role::where('guard_name', 'admin')
            ->withCount('permissions')
            ->orderByRaw("name = 'superadmin' DESC")
            ->orderBy('name')
            ->get();

        return view('backend.role.index', compact('roles'));
    }

    public function create()
    {
        $permissionGroups = $this->permissionGroupsForForm();
        $totalPermissions = array_sum(array_map('count', $permissionGroups));

        return view('backend.role.create', compact('permissionGroups', 'totalPermissions'));
    }

    public function store(RoleRequest $request)
    {
        try {
            DB::beginTransaction();

            $role = Role::create([
                'name' => strtolower($request->name),
                'guard_name' => 'admin',
            ]);

            $role->syncPermissions($request->permissions);

            app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

            DB::commit();

            return redirect()->route('admin.roles.index')->with(['message' => 'Role created successfully', 'alert-type' => 'success']);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating role: ' . $e->getMessage());
            return redirect()->back()->withInput()->with(['message' => 'Error creating role: ' . $e->getMessage(), 'alert-type' => 'error']);
        }
    }

    public function edit(Role $role)
    {
        $permissionGroups = $this->permissionGroupsForForm();
        $selectedPermissionIds = $role->permissions->pluck('id');
        $totalPermissions = array_sum(array_map('count', $permissionGroups));

        return view('backend.role.edit', compact('role', 'permissionGroups', 'selectedPermissionIds', 'totalPermissions'));
    }

    public function update(RoleRequest $request, Role $role)
    {
        if (strtolower($role->name) == 'superadmin') {
            return redirect()->route('admin.roles.index')->with(['message' => 'Cannot modify the default role', 'alert-type' => 'danger']);
        }

        try {
            DB::beginTransaction();

            $role->update([
                'name' => strtolower($request->name),
            ]);

            $role->syncPermissions($request->permissions);

            app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

            DB::commit();

            return redirect()->route('admin.roles.index')->with(['message' => 'Role updated successfully', 'alert-type' => 'success']);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating role: ' . $e->getMessage());
            return redirect()->back()->withInput()->with(['message' => 'Error updating role. Please try again.', 'alert-type' => 'error']);
        }
    }

    public function destroy(Role $role)
    {
        if (strtolower($role->name) == 'superadmin') {
            return redirect()->route('admin.roles.index')->with(['message' => 'Cannot delete the default role.', 'alert-type' => 'danger']);
        }

        if ($role->users()->count() > 0) {
            return redirect()->route('admin.roles.index')->with(['message' => 'Cannot delete role that has users assigned.', 'alert-type' => 'danger']);
        }

        try {
            DB::beginTransaction();
            $role->permissions()->detach();
            $role->delete();
            DB::commit();

            return redirect()->route('admin.roles.index')->with(['message' => 'Role deleted successfully', 'alert-type' => 'success']);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('admin.roles.index')->with(['message' => 'Error deleting role: ' . $e->getMessage(), 'alert-type' => 'error']);
        }
    }

    /**
     * Group admin permissions as [ resourceKey => [ action => Permission ] ].
     * Resource is everything after "admin." except the final segment (action).
     */
    protected function permissionGroupsForForm(): array
    {
        $permissions = Permission::where('guard_name', 'admin')
            ->where('name', 'not like', 'admin.vendors.%')
            ->orderBy('name')
            ->get();
        $groups = [];

        foreach ($permissions as $permission) {
            $name = $permission->name;
            if (! Str::startsWith($name, 'admin.')) {
                if (! isset($groups['_other'])) {
                    $groups['_other'] = [];
                }
                $groups['_other'][$name] = $permission;

                continue;
            }

            $rest = substr($name, 6);
            $segments = explode('.', $rest);
            if (count($segments) < 2) {
                if (! isset($groups['_other'])) {
                    $groups['_other'] = [];
                }
                $groups['_other'][$name] = $permission;

                continue;
            }

            $action = array_pop($segments);
            $resource = implode('.', $segments);
            if (! isset($groups[$resource])) {
                $groups[$resource] = [];
            }
            $groups[$resource][$action] = $permission;
        }

        $sidebarOrder = [
            'dashboard',
            'products',
            'product-pricing',
            'productcategories',
            'applications',
            'customers',
            'credit-approvals',
            'customertype',
            'customer-import',
            'customer-pricing',
            'service-tickets',
            'orders',
            'refunds',
            'quotes',
            'coupons',
            'brochure-requests',
            'blog',
            'blogcategory',
            'productadvice',
            'homepage-sliders',
            'reviews',
            'testimonials',
            'subscribers',
            'email-templates',
            'admins',
            'roles',
            'permissions',
            'currencies',
            'order-statuses',
            'settings',
        ];

        $orderedGroups = [];
        foreach ($sidebarOrder as $key) {
            if (isset($groups[$key])) {
                $orderedGroups[$key] = $groups[$key];
                unset($groups[$key]);
            }
        }

        ksort($groups);

        return array_merge($orderedGroups, $groups);
    }
}
