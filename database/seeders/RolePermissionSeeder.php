<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run()
    {
        // Buat atau dapatkan role admin
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $petugasRole = Role::firstOrCreate(['name' => 'petugas']);

        // Buat permission
        $permissions = [
            'view dashboard',
            'manage users',
            'manage tasks',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Asign permission ke role
        $adminRole->syncPermissions(Permission::all());
        $petugasRole->syncPermissions(['view dashboard', 'manage tasks']);
    }
}


