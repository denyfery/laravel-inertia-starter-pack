<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Reset cache Spatie (Wajib)
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 2. Buat Daftar Permission
        $permissions = [
            'create-user',
            'edit-user',
            'delete-user',
            'view-report',
            'manage-settings'
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // 3. Buat Daftar Role dan Pasang Permission-nya
        
        // Super Admin (Bisa melakukan apa saja, otomatis dapet semua permission)
        $superAdminRole = Role::create(['name' => 'Super Admin']);
        $superAdminRole->givePermissionTo(Permission::all());

        // Admin (Hanya bisa kelola user dan lihat report)
        $adminRole = Role::create(['name' => 'Admin']);
        $adminRole->givePermissionTo(['create-user', 'edit-user', 'view-report']);

        // Manager (Hanya bisa lihat report)
        $managerRole = Role::create(['name' => 'Manager']);
        $managerRole->givePermissionTo(['view-report']);

        // Staff & User biasa (Tidak punya permission khusus di awal)
        Role::create(['name' => 'Staff']);
        Role::create(['name' => 'User']);

        // 4. Buat Akun Contoh untuk Testing Login
        $superAdmin = User::create([
            'name' => 'Dimas Super Admin',
            'email' => 'superadmin@example.com',
            'password' => Hash::make('password123'), // Jangan lupa diganti nanti
        ]);
        // Pasang role Super Admin ke user ini
        $superAdmin->assignRole($superAdminRole);
    }
}