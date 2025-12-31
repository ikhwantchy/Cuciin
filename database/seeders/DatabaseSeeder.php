<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Service;
use App\Models\Banner;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create Admin User
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@laundry.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '081234567892',
        ]);

        // Create Owner User
        $owner = User::create([
            'name' => 'Owner User',
            'email' => 'owner@laundry.com',
            'password' => Hash::make('password'),
            'role' => 'owner',
            'phone' => '081234567893',
        ]);

        // Create Employee User
        $employeeUser = User::create([
            'name' => 'Employee User',
            'email' => 'employee@laundry.com',
            'password' => Hash::make('password'),
            'role' => 'employee',
            'phone' => '081234567890',
        ]);

        Employee::create([
            'user_id' => $employeeUser->id,
            'employee_code' => 'EMP001',
            'name' => 'Employee User',
            'email' => 'employee@laundry.com',
            'phone' => '081234567890',
            'address' => 'Jl. Employee No. 123',
            'position' => 'Kasir',
            'salary' => 3000000,
            'hire_date' => now(),
        ]);

        // Create Customer User
        $customerUser = User::create([
            'name' => 'Customer User',
            'email' => 'customer@laundry.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'phone' => '081234567891',
        ]);

        Customer::create([
            'user_id' => $customerUser->id,
            'customer_code' => 'CUST001',
            'name' => 'Customer User',
            'email' => 'customer@laundry.com',
            'phone' => '081234567891',
            'address' => 'Jl. Customer No. 456',
        ]);

        // Create Services matching specification
        $services = [
            [
                'name' => 'Cuci Kering',
                'description' => 'Layanan cuci kering untuk pakaian ringan dan tidak memerlukan setrika',
                'price_per_kg' => 8000,
                'price_per_piece' => 0,
                'type' => 'kg',
                'estimated_hours' => 24,
                'status' => 'active',
            ],
            [
                'name' => 'Cuci Setrika',
                'description' => 'Layanan lengkap mencuci dan menyetrika pakaian',
                'price_per_kg' => 12000,
                'price_per_piece' => 0,
                'type' => 'kg',
                'estimated_hours' => 48,
                'status' => 'active',
            ],
            [
                'name' => 'Cuci Express',
                'description' => 'Layanan cuci cepat selesai dalam 3 jam',
                'price_per_kg' => 20000,
                'price_per_piece' => 0,
                'type' => 'kg',
                'estimated_hours' => 3,
                'status' => 'active',
            ],
            [
                'name' => 'Cuci Sepatu',
                'description' => 'Layanan cuci sepatu dengan teknik khusus',
                'price_per_kg' => 0,
                'price_per_piece' => 25000,
                'type' => 'piece',
                'estimated_hours' => 48,
                'status' => 'active',
            ],
            [
                'name' => 'Setrika Saja',
                'description' => 'Layanan setrika untuk pakaian yang sudah dicuci',
                'price_per_kg' => 5000,
                'price_per_piece' => 0,
                'type' => 'kg',
                'estimated_hours' => 12,
                'status' => 'active',
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }

        // Create Inventory items - COMMENTED OUT (table not created yet)
        /*
        $inventoryItems = [
            [
                'item_name' => 'Detergen Cair 1L',
                'category' => 'Chemical',
                'quantity' => 50,
                'unit' => 'bottle',
                'unit_price' => 15000,
                'min_stock' => 10,
                'max_stock' => 100,
                'description' => 'Detergen cair untuk cucian berkualitas',
            ],
            [
                'item_name' => 'Pewangi Baju 500ml',
                'category' => 'Chemical',
                'quantity' => 30,
                'unit' => 'bottle',
                'unit_price' => 12000,
                'min_stock' => 5,
                'max_stock' => 50,
                'description' => 'Pewangi baju dengan aroma segar',
            ],
            [
                'item_name' => 'Plastik Laundry',
                'category' => 'Packaging',
                'quantity' => 200,
                'unit' => 'pack',
                'unit_price' => 2000,
                'min_stock' => 50,
                'max_stock' => 500,
                'description' => 'Plastik untuk packaging laundry',
            ],
        ];

        foreach ($inventoryItems as $item) {
            Inventory::create($item);
        }
        */

        // Create Banners
        $banners = [
            [
                'title' => 'Promo Awal Tahun - Diskon 20%',
                'image_path' => 'banners/promo-tahun-baru.jpg',
                'link_url' => '/promo/tahun-baru',
                'start_date' => now()->subDays(7),
                'end_date' => now()->addDays(7),
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Cuci Express - 3 Jam Jadi!',
                'image_path' => 'banners/cuci-express.jpg',
                'link_url' => '/services/express',
                'start_date' => now()->subDays(1),
                'end_date' => now()->addDays(30),
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Member Baru - Diskon 10%',
                'image_path' => 'banners/member-baru.jpg',
                'link_url' => '/register',
                'start_date' => now()->subDays(15),
                'end_date' => now()->addDays(15),
                'is_active' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($banners as $banner) {
            Banner::create($banner);
        }

        // Create sample orders for customer - COMMENTED OUT (column mismatch)
        /*
        $customerUser = User::where('email', 'customer@laundry.com')->first();
        $customer = Customer::where('user_id', $customerUser->id)->first();
        
        if ($customer) {
            $services = Service::where('status', 'active')->get();
            
            // Create 3 sample orders
            for ($i = 1; $i <= 3; $i++) {
                $order = Order::create([
                    'order_number' => 'LNDR-' . now()->format('Ymd') . '-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                    'customer_id' => $customer->id,
                    'employee_id' => null,
                    'order_date' => now()->subDays($i),
                    'pickup_date' => null,
                    'delivery_date' => null,
                    'total_weight' => 5,
                    'total_amount' => 60000,
                    'discount' => 0,
                    'final_amount' => 60000,
                    'status' => $i == 1 ? 'completed' : ($i == 2 ? 'processing' : 'pending'),
                    'payment_status' => $i == 1 ? 'paid' : 'unpaid',
                    'notes' => 'Sample order ' . $i,
                    'pickup_required' => true,
                    'delivery_required' => false,
                    'pickup_address' => $customer->address,
                    'delivery_address' => null,
                    'estimated_finish_at' => now()->addDays($i),
                    'finished_at' => $i == 1 ? now()->subDays(1) : null,
                ]);

                // Add order items
                OrderItem::create([
                    'order_id' => $order->id,
                    'service_id' => $services->first()->id,
                    'item_name' => $services->first()->name,
                    'weight' => 5,
                    'quantity' => 1,
                    'price_per_unit' => 12000,
                    'total_price' => 60000,
                    'special_instructions' => null,
                    'status' => 'pending',
                ]);

                // Update customer stats
                $customer->increment('total_orders');
                $customer->increment('total_spent', 60000);
            }
        }
        */
    }
}
