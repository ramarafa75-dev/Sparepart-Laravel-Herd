<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleAndUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $manager = Role::firstOrCreate(['name' => 'Manager']);
        $staff   = Role::firstOrCreate(['name' => 'Staff']);

        Permission::firstOrCreate(['name' => 'create sparepart']);
        Permission::firstOrCreate(['name' => 'read sparepart']);
        Permission::firstOrCreate(['name' => 'update sparepart']);
        Permission::firstOrCreate(['name' => 'delete sparepart']);
        Permission::firstOrCreate(['name' => 'edit sparepart']);
        Permission::firstOrCreate(['name' => 'update stok']);
        Permission::firstOrCreate(['name' => 'view sparepart']);

        $manager->givePermissionTo(['create sparepart', 'read sparepart', 'update sparepart', 'delete sparepart', 'edit sparepart', 'update stok', 'view sparepart']);
        $staff->givePermissionTo(['read sparepart', 'update stok', 'view sparepart', 'edit sparepart']);

        $userManager = User::firstOrCreate(
            ['email' => 'manager@example.com'],
            ['name' => 'Manager User', 'password' => Hash::make('password')]
        );
        $userManager->assignRole('Manager');

        $userStaff = User::firstOrCreate(
            ['email' => 'staff@example.com'],
            ['name' => 'Staff User', 'password' => Hash::make('password')]
        );
        $userStaff->assignRole('Staff');
    }
}
