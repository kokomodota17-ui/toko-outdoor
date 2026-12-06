<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Http\Request;

class RbacController extends Controller
{
    public function index()
    {
        $roles = Role::with('permissions')->get();
        $permissions = Permission::all();
        return view('rbac.index', compact('roles', 'permissions'));
    }

    public function update(Request $request, Role $role)
    {
        // Sinkronisasi checkbox permission yang dipilih ke tabel pivot permission_role
        $role->permissions()->sync($request->permissions ?? []);
        return back()->with('success', 'Hak akses RBAC untuk role ' . $role->label . ' berhasil diperbarui!');
    }
}