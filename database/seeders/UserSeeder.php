<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Customer;
use App\Models\Employee;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin User
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@laundry.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create Owner User
        $owner = User::create([
            'name' => 'Owner',
            'email' => 'owner@laundry.com',
            'password' => Hash::make('password'),
            'role' => 'owner',
        ]);

        // Create Employee User
        $employeeUser = User::create([
            'name' => 'Employee',
            'email' => 'employee@laundry.com',
            'password' => Hash::make('password'),
            'role' => 'employee',
        ]);

        Employee::create([
            'user_id' => $employeeUser->id,
            'phone' => '081234567890',
            'address' => 'Jl. Karyawan No. 1',
            'position' => 'Staff',
            'salary' => 3000000,
        ]);

        // Create Customer User
        $customerUser = User::create([
            'name' => 'Customer User',
            'email' => 'customer@example.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        Customer::create([
            'user_id' => $customerUser->id,
            'phone' => '081234567891',
            'address' => 'Jl. Customer No. 1',
        ]);

        $this->command->info('Users created successfully!');
        $this->command->info('Admin: admin@laundry.com / password');
        $this->command->info('Owner: owner@laundry.com / password');
        $this->command->info('Employee: employee@laundry.com / password');
        $this->command->info('Customer: customer@example.com / password');
    }
}
