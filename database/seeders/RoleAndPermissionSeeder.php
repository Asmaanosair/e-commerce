<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RoleAndPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Define all permissions grouped by module
        $permissions = [
            // Products Module
            'products.view', 'products.create', 'products.edit', 'products.delete', 'products.import', 'products.export',

            // Categories Module
            'categories.view', 'categories.create', 'categories.edit', 'categories.delete',

            // Brands Module
            'brands.view', 'brands.create', 'brands.edit', 'brands.delete',

            // Orders Module
            'orders.view', 'orders.update_status', 'orders.cancel', 'orders.refund', 'orders.export',

            // Customers Module
            'customers.view', 'customers.create', 'customers.edit', 'customers.delete', 'customers.block', 'customers.export',

            // Reports Module
            'reports.view_sales', 'reports.view_inventory', 'reports.view_customers', 'reports.export',

            // Settings Module
            'settings.view', 'settings.edit', 'settings.manage_admins', 'settings.manage_roles',

            // CMS Module
            'cms.view', 'cms.create', 'cms.edit', 'cms.delete', 'cms.publish',

            // Promotions Module
            'promotions.view', 'promotions.create', 'promotions.edit', 'promotions.delete',

            // Reviews Module
            'reviews.view', 'reviews.moderate', 'reviews.delete',

            // Shipping Module
            'shipping.view', 'shipping.manage',

            // Payments Module
            'payments.view', 'payments.refund',
        ];

        // Create all permissions for 'admin' guard
        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission, 'guard_name' => 'admin']);
        }

        // Define roles with their permissions
        $roles = [
            'super_admin' => Permission::all(), // Super Admin gets all permissions

            'admin' => [
                'products.*', 'categories.*', 'brands.*',
                'orders.view', 'orders.update_status', 'orders.export',
                'customers.view', 'customers.edit', 'customers.export',
                'reports.*',
            ],

            'product_manager' => [
                'products.*', 'categories.*', 'brands.*',
                'reports.view_inventory', 'reports.export',
            ],

            'order_manager' => [
                'orders.*',
                'shipping.*',
                'payments.view', 'payments.refund',
                'customers.view',
                'reports.view_sales', 'reports.export',
            ],

            'customer_support' => [
                'orders.view', 'orders.update_status',
                'customers.view', 'customers.edit',
                'reviews.*',
            ],

            'content_editor' => [
                'cms.*',
                'products.view', 'products.edit',
                'promotions.*',
            ],

            'accountant' => [
                'orders.view', 'orders.export',
                'reports.*',
                'payments.view',
            ],
        ];

        // Create roles and assign permissions
        foreach ($roles as $roleName => $rolePermissions) {
            $role = Role::create(['name' => $roleName, 'guard_name' => 'admin']);

            if ($rolePermissions instanceof \Illuminate\Support\Collection) {
                // Super Admin gets all permissions
                $role->givePermissionTo($rolePermissions);
            } else {
                // Other roles get specific permissions (with wildcard support)
                $assignedPermissions = [];
                foreach ($rolePermissions as $pattern) {
                    if (str_contains($pattern, '*')) {
                        // Handle wildcard permissions (e.g., 'products.*')
                        $prefix = str_replace('.*', '', $pattern);
                        $matchingPermissions = Permission::where('name', 'like', $prefix . '.%')->pluck('name');
                        $assignedPermissions = array_merge($assignedPermissions, $matchingPermissions->toArray());
                    } else {
                        $assignedPermissions[] = $pattern;
                    }
                }
                $role->givePermissionTo(array_unique($assignedPermissions));
            }
        }

        $this->command->info('Roles and Permissions created successfully!');
    }
}
