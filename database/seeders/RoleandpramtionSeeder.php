<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleAndPramtionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'api',
        ]);
        Role::firstOrCreate([
            'name' => 'doctor',
            'guard_name' => 'api',
        ]);
        Role::firstOrCreate([
            'name' => 'receptionist',
            'guard_name' => 'api',
        ]);
    }
}
