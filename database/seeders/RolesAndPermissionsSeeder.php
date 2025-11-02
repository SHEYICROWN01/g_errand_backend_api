<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Roles
        Role::create(['name' => 'Admin']);
        Role::create(['name' => 'Rider']);
        Role::create(['name' => 'Customer']);

        // We can create specific permissions here later, for example:
        // Permission::create(['name' => 'edit orders']);
        // Permission::create(['name' => 'delete users']);
    }
}
