<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $roles = [
            'admin' => 'Administrator',
            'warehouse' => 'Warehouse',
            'production' => 'Production',
            'customer_service' => 'Customer Service',
            'marketing' => 'Marketing',
        ];
        $roleModels = [];
        foreach ($roles as $name => $label) {
            $roleModels[$name] = Role::updateOrCreate(['name' => $name], ['label' => $label]);
        }

        $permissionLabels = [
            'view_operations_dashboard' => 'View operations dashboard',
            'manage_products' => 'Manage products',
            'manage_inventory' => 'Manage inventory',
            'manage_production' => 'Manage production',
            'manage_customer_orders' => 'Manage customer orders',
            'manage_promo_banners' => 'Manage promo banners',
            'manage_staff_roles' => 'Manage staff roles',
            'view_all_customers' => 'View customer directory',
        ];
        $permissionModels = [];
        foreach ($permissionLabels as $name => $label) {
            $permissionModels[$name] = Permission::updateOrCreate(['name' => $name], ['label' => $label]);
        }

        $rolePermissions = [
            'admin' => array_keys($permissionLabels),
            'warehouse' => ['view_operations_dashboard', 'manage_inventory'],
            'production' => ['view_operations_dashboard', 'manage_production'],
            'customer_service' => ['view_operations_dashboard', 'manage_customer_orders', 'view_all_customers'],
            'marketing' => ['view_operations_dashboard', 'manage_promo_banners'],
        ];
        foreach ($rolePermissions as $roleName => $permissionNames) {
            $roleModels[$roleName]->permissions()->sync(collect($permissionNames)->map(fn ($name) => $permissionModels[$name]->id));
        }

        // $user = User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // $user->roles()->syncWithoutDetaching([$userRole->id]);

        // Assign this account as an admin only for local development.
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin User', 'password' => 'password']
        );
        $admin->roles()->syncWithoutDetaching([$roleModels['admin']->id]);
    }
}
