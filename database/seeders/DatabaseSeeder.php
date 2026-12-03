<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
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

        // $userRole = Role::firstOrCreate(['name' => 'user'], ['label' => 'Customer']);
        $adminRole = Role::firstOrCreate(['name' => 'admin'], ['label' => 'Administrator']);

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
        $admin->roles()->syncWithoutDetaching([$adminRole->id]);
    }
}
