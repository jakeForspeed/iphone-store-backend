<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();
        /*
        |----------------------------------------------------
        | 1. CREATE ROLES
        |----------------------------------------------------
        */
        $adminRole = Role::firstOrCreate([
            'name' => 'admin',
        ]);

        $customerRole = Role::firstOrCreate([
            'name' => 'customer',
        ]);

        /*
        |----------------------------------------------------
        | 2. CREATE PERMISSIONS (OPTIONAL BUT RECOMMENDED)
        |----------------------------------------------------
        */
        $permissions = [
            // Product management
            'product.view',
            'product.create',
            'product.update',
            'product.delete',
            // Category management
            'category.view',
            'category.create',
            'category.update',
            'category.delete',
            // Orders (future-ready)
            'order.view',
            'order.create',
            'order.update',
            'order.delete',
        ];
        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
            ]);
        }
        /*
        |----------------------------------------------------
        | 3. ASSIGN PERMISSIONS TO ROLES
        |----------------------------------------------------
        */

        // ADMIN = FULL ACCESS
        $adminRole->givePermissionTo(Permission::all());

        // CUSTOMER = LIMITED ACCESS
        $customerRole->givePermissionTo([
            'product.view',
            'category.view',
            'order.view',
            'order.create',
        ]);

        $adminUser = User::firstOrCreate([
            'name' => 'Admin Admin',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('12345'),
        ])
        ->assignRole('admin');

        $customerUser = User::firstOrCreate([
            'name' => 'Customer Customer',
            'email' => 'customer@gmail.com',
            'password' => bcrypt('12345'),
        ])
        ->assignRole('customer');
    }
}
