<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\AdminRequest;
use App\Http\Requests\Backend\AdminUpdateRequest;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:admin.admins.index')->only('index');
        $this->middleware('permission:admin.admins.create')->only('create', 'store');
        $this->middleware('permission:admin.admins.edit')->only('edit', 'update');
        $this->middleware('permission:admin.admins.delete')->only('destroy');
    }

    public function index()
    {
        $admins = Admin::with('roles')->where('id', '!=', auth('admin')->id())->get();
        return view('backend.admin.index', compact('admins'));
    }

    public function create()
    {
        $roles = Role::where('name', '!=', 'superadmin')->get();
        $isSuperAdmin = auth('admin')->user()->hasRole('superadmin');
        return view('backend.admin.create', compact('roles', 'isSuperAdmin'));
    }

    public function store(AdminRequest $request)
    {
        $admin = Admin::create([
            'name' => $request->name,
            'email' => strtolower(trim((string)$request->email)),
            'password' => Hash::make($request->password),
            'status' => $request->status,
            'email_verified_at' => null,
            'must_reset_password' => true,
            // Only a superadmin may set the salesperson code (it restricts which customers the admin sees).
            'salesperson_code' => auth('admin')->user()->hasRole('superadmin') && $request->filled('salesperson_code')
                ? trim($request->salesperson_code)
                : null,
        ]);

        if (auth('admin')->user()->hasRole('superadmin') && $request->has('roles')) {
            $superAdminRole = Role::where('name', 'superadmin')->first();
            $superAdminId = $superAdminRole ? $superAdminRole->id : 0;
            $roleIds = array_filter((array)$request->roles, function($r) use ($superAdminId) {
                return (int)$r !== (int)$superAdminId && strtolower((string)$r) !== 'superadmin';
            });
            $roleNames = Role::whereIn('id', $roleIds)->pluck('name')->toArray();
            $admin->syncRoles($roleNames);
        }

        $notification = [
            'message' => 'Admin created successfully',
            'alert-type' => 'success'
        ];

        return redirect()->route('admin.admins.index')->with($notification);
    }

    public function edit(Admin $admin)
    {
        if ($admin->id === auth('admin')->id()) {
            $notification = [
                'message' => 'You cannot edit your own account.',
                'alert-type' => 'error'
            ];
            return redirect()->route('admin.admins.index')->with($notification);
        }

        $roles = Role::where('name', '!=', 'superadmin')->get();
        $admin->load('roles');

        // Check if current user is superadmin
        $isSuperAdmin = auth('admin')->user()->hasRole('superadmin');

        return view('backend.admin.edit', compact('admin', 'roles', 'isSuperAdmin'));
    }

    public function update(AdminUpdateRequest $request, Admin $admin)
    {
        if ($admin->id === auth('admin')->id()) {
            $notification = [
                'message' => 'You cannot update your own account.',
                'alert-type' => 'error'
            ];
            return redirect()->route('admin.admins.index')->with($notification);
        }

        // Prevent superadmin edit
        if ($admin->hasRole('superadmin') && !auth('admin')->user()->hasRole('superadmin')) {
            $notification = [
                'message' => 'You cannot edit superadmin account.',
                'alert-type' => 'error'
            ];
            return redirect()->route('admin.admins.index')->with($notification);
        }

        $isSuperAdmin = auth('admin')->user()->hasRole('superadmin');

        $newEmail = strtolower(trim((string)$request->email));
        $emailChanged = ($newEmail !== strtolower((string)$admin->email));

        if ($emailChanged && !$isSuperAdmin) {
            $notification = [
                'message' => 'Only Super Admin can change admin email addresses.',
                'alert-type' => 'error'
            ];
            return redirect()->route('admin.admins.index')->with($notification);
        }

        $data = [
            'name' => $request->name,
            'email' => $newEmail,
            'status' => $request->status,
        ];

        if ($isSuperAdmin) {
            $data['salesperson_code'] = $request->filled('salesperson_code') ? trim($request->salesperson_code) : null;
        }

        if ($emailChanged) {
            $data['email_verified_at'] = null;
            $data['remember_token'] = \Illuminate\Support\Str::random(60);
        }

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $admin->update($data);

        if ($emailChanged) {
            try {
                \Illuminate\Support\Facades\DB::table('sessions')->where('user_id', $admin->id)->delete();
            } catch (\Exception $e) {
                // Ignore if sessions table not used
            }
        }

        // Only update roles if user is superadmin
        if (auth('admin')->user()->hasRole('superadmin') && $request->has('roles')) {
            $superAdminRole = Role::where('name', 'superadmin')->first();
            $superAdminId = $superAdminRole ? $superAdminRole->id : 0;
            $roleIds = array_filter((array)$request->roles, function($r) use ($superAdminId) {
                return (int)$r !== (int)$superAdminId && strtolower((string)$r) !== 'superadmin';
            });
            $roleNames = Role::whereIn('id', $roleIds)->pluck('name')->toArray();
            if ($admin->hasRole('superadmin')) {
                $roleNames[] = 'superadmin';
            }
            $admin->syncRoles($roleNames);
        }

        $notification = [
            'message' => 'Admin updated successfully',
            'alert-type' => 'success'
        ];

        return redirect()->route('admin.admins.index')->with($notification);
    }

    public function destroy(Admin $admin)
    {
        if ($admin->id === auth('admin')->id()) {
            $notification = [
                'message' => 'You cannot delete your own account',
                'alert-type' => 'error'
            ];
            return back()->with($notification);
        }

        if ($admin->hasRole('superadmin')) {
            $notification = [
                'message' => 'Superadmin account cannot be deleted.',
                'alert-type' => 'error'
            ];
            return back()->with($notification);
        }

        $admin->delete();

        $notification = [
            'message' => 'Admin deleted successfully',
            'alert-type' => 'success'
        ];

        return back()->with($notification);
    }
}
