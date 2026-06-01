<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Inertia\Inertia;
use Illuminate\Support\Facades\Gate;

class RoleController extends Controller
{
    /**
     * Menampilkan daftar Role dan Permission
     */
    public function index()
    {
        // Benteng pertahanan: Hanya manage-settings yang boleh kelola Role & Permission
        // if (Gate::denies('manage-settings')) {
        //     abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');
        // }

        // Ambil semua role beserta permission yang melekat di dalamnya
        $roles = Role::with('permissions')->get();

        // Ambil semua permission yang ada di sistem untuk modal pilihan nanti
        $permissions = Permission::all();

        return Inertia::render('Admin/Roles/Index', [
            'roles' => $roles,
            'permissions' => $permissions
        ]);
    }

    /**
     * Menyimpan Role Baru beserta Permission-nya
     */
    public function store(Request $request)
    {
        if (Gate::denies('manage-settings')) {
            abort(403, 'Anda tidak memiliki hak akses.');
        }

        $request->validate([
            'name' => 'required|string|max:50|unique:roles,name',
            'permissions' => 'array' // Array berisi ID atau nama permission yang dicentang
        ]);

        // 1. Buat Role Baru
        $role = Role::create(['name' => $request->name]);

        // 2. Tempelkan Permission yang dipilih ke Role tersebut
        if ($request->has('permissions')) {
            $role->givePermissionTo($request->permissions);
        }

        return redirect()->back()->with('success', 'Role baru berhasil dibuat!');
    }

    /**
     * Memperbarui Permission pada Role yang dipilih
     */
    public function update(Request $request, Role $role)
    {
        if (Gate::denies('manage-settings')) {
            abort(403, 'Anda tidak memiliki hak akses.');
        }

        $request->validate([
            'permissions' => 'array'
        ]);

        // Spatie memiliki fungsi syncPermissions() untuk otomatis mencocokkan data baru.
        // Yang dicentang akan ditambah, yang dilepas centangannya akan otomatis dihapus dari database.
        if ($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        } else {
            // Jika semua checkbox dikosongkan, hapus semua permission dari role ini
            $role->syncPermissions([]);
        }

        return redirect()->back()->with('success', 'Hak akses Role berhasil diperbarui!');
    }

    /**
     * Menghapus Role dari Sistem (Dengan Proteksi)
     */
    public function destroy(Role $role)
    {
        if (Gate::denies('manage-settings')) {
            abort(403, 'Anda tidak memiliki hak akses.');
        }

        // PROTEKSI UTAMA: Cegah penghapusan role bawaan sistem yang krusial
        $protectedRoles = ['Super Admin', 'Admin', 'User', 'Staff'];

        if (in_array($role->name, $protectedRoles)) {
            return redirect()->back()->withErrors([
                'error' => "Role '{$role->name}' adalah komponen inti sistem dan tidak boleh dihapus!"
            ]);
        }

        // Hapus relasi permission terlebih dahulu (bersihkan jembatan)
        $role->syncPermissions([]);

        // Hapus Role dari database
        $role->delete();

        return redirect()->back()->with('success', 'Role berhasil dihapus dari sistem.');
    }
}
