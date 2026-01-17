<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    //this method will show  permission page
    public function index()
    {
        $permissions = Permission::orderBy('created_at', 'ASC')->paginate(3);
        return view('permissions.list', compact('permissions'));
    }

    //this method will show create permission page
    public function create()
    {
        return view('permissions.create');
    }

    //this method will insert permission page
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:permissions',
        ]);

        if ($validator->passes()) {
            Permission::create([
                'name' => $request->name,
            ]);
            return redirect()->route('permissions.index')->with('success', 'Permissions added successfully.');
        } else {
            return redirect()->route('permissions.create')->withInput()->withErrors($validator);
        }
    }

    //this method will show edit permission page
    public function edit($id)
    {
        $permission = Permission::findOrFail($id);
        return view('permissions.edit', [
            'permission' => $permission,
        ]);
    }

    //this method will update permission page
    public function update($id, Request $request)
    {
        $permission = Permission::findOrFail($id);
        $validator  = Validator::make($request->all(), [
            'name' => 'required|unique:permissions,name,' . $id . ',id',
        ]);
        if ($validator->passes()) {
            $permission->name = $request->name;
            $permission->save();

            return redirect()->route('permissions.index')->with('success', 'Permissions update successfully.');
        } else {
            return redirect()->route('permissions.edit', $id)->withInput()->withErrors($validator);
        }
    }

    //this method will delete permission in DB
    public function destroy($id)
    {
        $permission = Permission::findOrFail($id);
        $permission->delete();

        return redirect()->route('permissions.index')
            ->with('success', 'Permission deleted successfully.');
    }

}
