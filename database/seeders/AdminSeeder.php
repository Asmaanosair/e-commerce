<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Domains\Admin\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Super Admin
        $superAdmin = Admin::create([
            'name' => 'Super Admin',
            'email' => 'admin@ecommerce.com',
            'password' => Hash::make('password'),
            'phone' => '+1234567890',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $superAdmin->assignRole('super_admin');

        $this->command->info('Super Admin created successfully!');
        $this->command->info('Email: admin@ecommerce.com');
        $this->command->info('Password: password');
        $this->command->warn('Please change the password after first login!');

        // Create additional test admins
        $admin = Admin::create([
            'name' => 'Regular Admin',
            'email' => 'staff@ecommerce.com',
            'password' => Hash::make('password'),
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $admin->assignRole('admin');

        $productManager = Admin::create([
            'name' => 'Product Manager',
            'email' => 'products@ecommerce.com',
            'password' => Hash::make('password'),
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $productManager->assignRole('product_manager');

        $this->command->info('Test admin accounts created successfully!');
    }
}
