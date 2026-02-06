<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\PermissionRequest;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PermissionController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:admin.permissions.index')->only(['index']);
        $this->middleware('permission:admin.permissions.create')->only(['create', 'store']);
        $this->middleware('permission:admin.permissions.edit')->only(['edit', 'update']);
        $this->middleware('permission:admin.permissions.delete')->only(['destroy']);
    }

    public function index()
    {
        $permissions = Permission::orderBy('id', 'DESC')->get();
        return view('backend.permission.index', compact('permissions'));
    }

    public function create()
    {
        $permissions = Permission::get();
        $roles = Role::get();
        return view('backend.permission.create', compact('permissions', 'roles'));
    }

    public function store(PermissionRequest $request)
    {
        try {
            DB::beginTransaction();

            $permission = Permission::create([
                'name' => strtolower($request->name),
                'guard_name' => 'admin',
            ]);

            $permission->syncPermissions($request->permissions);

            DB::commit();

            return redirect()->route('admin.permissions.index')->with('success', 'Permission created successfully');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating permission: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Error creating permission: ' . $e->getMessage());
        }
    }

    public function edit(Permission $permission)
    {
        $permissions = Permission::all();
        return view('backend.permission.edit', compact('permission', 'permissions'));
    }

    public function update(PermissionRequest $request, Permission $permission)
    {
        if (strtolower($permission->name) == 'superadmin') {
            return redirect()->route('admin.permissions.index')->with('error', 'You cannot update the Super Admin permission');
        }

        try {
            DB::beginTransaction();

            $permission->update([
                'name' => strtolower($request->name),
                'status' => $request->status,
            ]);

            $permission->syncPermissions($request->permissions);

            DB::commit();

            return redirect()->route('admin.permissions.index')->with('success', 'Permission updated successfully');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating permission: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Error updating permission. Please try again.');
        }
    }

    public function destroy(Permission $permission)
    {
        if (strtolower($permission->name) == 'superadmin') {
            return redirect()->route('admin.permissions.index')->with('error', 'Super Admin permission cannot be deleted.');
        }

        if ($permission->roles()->count() > 0) {
            return redirect()->route('admin.permissions.index')->with('error', 'Roles assigned to this permission.');
        }

        try {
            DB::beginTransaction();
            $permission->roles()->detach();
            $permission->delete();
            DB::commit();

            return redirect()->route('admin.permissions.index')->with('success', 'Permission deleted successfully');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('admin.permissions.index')->with('error', 'Error deleting permission: ' . $e->getMessage());
        }
    }
}
