<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\RoleRequest;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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
        $roles = Role::orderBy('id', 'DESC')->get();
        $permissions = Permission::orderBy('name', 'asc')->get();
        return view('backend.role.index', compact('roles', 'permissions'));
    }

    public function create()
    {
        $permissions = Permission::orderBy('name', 'asc')->get();
        $roles = Role::orderBy('name', 'asc')->get();
        return view('backend.role.create', compact('permissions', 'roles'));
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
        $permissions = Permission::orderBy('name', 'asc')->get();
        return view('backend.role.edit', compact('role', 'permissions'));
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
                'status' => $request->status,
            ]);

            $role->syncPermissions($request->permissions);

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
}
