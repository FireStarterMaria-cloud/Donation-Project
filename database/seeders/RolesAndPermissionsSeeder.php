<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Permissions
        Permission::create(['name' => 'manage campaigns']);
        Permission::create(['name' => 'manage users']);
        Permission::create(['name' => 'manage donations']);
        Permission::create(['name' => 'manage organizations']);
        Permission::create(['name' => 'manage categories']);
        Permission::create(['name' => 'manage subscriptions']);
        Permission::create(['name' => 'view dashboard']);
        Permission::create(['name' => 'make donation']);

        // Create Roles
        $admin      = Role::create(['name' => 'admin']);
        $orgManager = Role::create(['name' => 'org-manager']);
        $donor      = Role::create(['name' => 'donor']);

        // Assign permissions to roles
        $admin->givePermissionTo(Permission::all());

        $orgManager->givePermissionTo([
            'manage campaigns',
            'manage donations',
            'view dashboard',
            'make donation',
        ]);

        $donor->givePermissionTo([
            'make donation',
        ]);

        // Assign admin role to YOUR account (Maria)
        $adminUser = User::where('email', 'firestartermaria@gmail.com')->first();
        if ($adminUser) {
            $adminUser->assignRole('admin');
        }
    }
}