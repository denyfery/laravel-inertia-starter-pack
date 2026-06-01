<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    /**
     * Menampilkan daftar user beserta role-nya
     */
    public function index()
    {
        $users = User::with('roles')->latest()->get();
        $roles = Role::all();

        return Inertia::render('Admin/Users/Index', [
            'users' => $users,
            'roles' => $roles,
        ]);
    }

    /**
     * Menyimpan user baru ke database dan memberikan Role
     */
    public function store(Request $request)
    {
        if (Gate::denies('create-user')) {
            abort(403, 'Anda tidak memiliki hak akses untuk membuat user baru.');
        }

        // Validasi input data
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|lowercase|email|max:255|unique:' . User::class,
            'password' => ['required', 'confirmed', Password::defaults()],
            'role' => 'required|string|exists:roles,name', // Validasi role harus ada di tabel roles
        ]);

        // Create User
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Pasang Role Spatie ke User baru tersebut
        $user->assignRole($request->role);

        return redirect()->route('users.index')->with('success', 'User berhasil dibuat.');
    }

    /**
     * Mengupdate data user dan mengubah Role-nya
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|lowercase|email|max:255|unique:users,email,' . $user->id,
            'role' => 'required|string|exists:roles,name',
            'password' => 'nullable|string|min:8',
        ]);

        // 1. Kumpulkan semua data yang mau diupdate ke dalam satu array
        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        // 2. Jika password diisi oleh admin, masukkan juga ke dalam array tersebut
        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        // 3. EKSEKUSI UPDATE CUMA SEKALI (Spatie langsung bisa baca semua perubahan secara akurat)
        $user->update($updateData);

        // 4. Sinkronisasi role
        $user->syncRoles([$request->role]);

        return redirect()->route('users.index')->with('success', 'User berhasil diperbarui.');
    }

    /**
     * Menghapus user dari database
     */
    public function destroy(User $user)
    {
        if (Gate::denies('delete-user')) {
            abort(403, 'Anda tidak memiliki hak akses untuk menghapus user.');
        }
        // Proteksi tambahan: Mencegah user menghapus akunnya sendiri secara tidak sengaja
        if (Auth::id() === $user->id) {
            return redirect()->back()->with('error', 'Anda tidak bisa menghapus akun Anda sendiri.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'User berhasil dihapus.');
    }
}
