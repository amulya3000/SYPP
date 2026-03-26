<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MenuItem;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@gmail.com'], [
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'is_approved' => true,
        ]);

        User::updateOrCreate(['email' => 'employee@gmail.com'], [
            'name' => 'Employee',
            'email' => 'employee@gmail.com',
            'password' => Hash::make('employee123'),
            'role' => 'employee',
            'is_approved' => false,
        ]);

        User::updateOrCreate(['email' => 'customer@gmail.com'], [
            'name' => 'Customer',
            'email' => 'customer@gmail.com',
            'password' => Hash::make('customer123'),
            'role' => 'customer',
            'is_approved' => false,
        ]);

        $defaultMenuItems = [
            ['name' => 'Chicken Momo', 'stock_quantity' => 60, 'is_active' => true],
            ['name' => 'Buff Chowmein', 'stock_quantity' => 50, 'is_active' => true],
            ['name' => 'Veg Thali Set', 'stock_quantity' => 40, 'is_active' => true],
            ['name' => 'Paneer Chili', 'stock_quantity' => 35, 'is_active' => true],
            ['name' => 'Masala Tea', 'stock_quantity' => 120, 'is_active' => true],
        ];

        foreach ($defaultMenuItems as $menuItem) {
            $menuItem['price'] = random_int(101, 499);
            MenuItem::updateOrCreate(
                ['name' => $menuItem['name']],
                $menuItem
            );
        }
    }
}
