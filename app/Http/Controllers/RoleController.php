<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    // Show roles listing
    public function index()
    {
        $roles = Role::with('permissions')->orderBy('created_at', 'ASC')->paginate(10);
        return view('roles.list', compact('roles'));
    }

    // Show create role form
    public function create()
    {
        $permissions = Permission::orderBy('name', 'ASC')->get();
        return view('roles.create', compact('permissions'));
    }

    // Store new role
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:roles,name',
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,id'
        ]);

        if ($validator->passes()) {
            $role = Role::create(['name' => $request->name]);
            
            if ($request->has('permissions')) {
                // Method 1: Permission names ব্যবহার করে
                $permissionNames = Permission::whereIn('id', $request->permissions)
                                            ->pluck('name')
                                            ->toArray();
                $role->syncPermissions($permissionNames);
                
                // Method 2: Direct IDs attach (যদি উপরেরটা কাজ না করে)
                // $role->permissions()->attach($request->permissions);
            }

            return redirect()->route('roles.index')
                ->with('success', 'Role created successfully.');
        }

        return redirect()->route('roles.create')
            ->withErrors($validator)
            ->withInput();
    }

    // Show edit role form
    public function edit($id)
    {
        $role = Role::with('permissions')->findOrFail($id);
        $permissions = Permission::orderBy('name', 'ASC')->get();
        $rolePermissions = $role->permissions->pluck('id')->toArray();
        
        return view('roles.edit', compact('role', 'permissions', 'rolePermissions'));
    }

    // Update role
    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:roles,name,' . $id . ',id',
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,id'
        ]);

        if ($validator->passes()) {
            $role->name = $request->name;
            $role->save();

            if ($request->has('permissions')) {
                // Method 1: Permission names ব্যবহার করে
                $permissionNames = Permission::whereIn('id', $request->permissions)
                                            ->pluck('name')
                                            ->toArray();
                $role->syncPermissions($permissionNames);
                
                // Method 2: Direct sync with IDs (যদি উপরেরটা কাজ না করে)
                // $role->permissions()->sync($request->permissions);
            } else {
                $role->syncPermissions([]);
            }

            return redirect()->route('roles.index')
                ->with('success', 'Role updated successfully.');
        }

        return redirect()->route('roles.edit', $id)
            ->withErrors($validator)
            ->withInput();
    }

    // Delete role
    public function destroy($id)
    {
        $role = Role::findOrFail($id);
        $role->delete();

        return redirect()->route('roles.index')
            ->with('success', 'Role deleted successfully.');
    }
}