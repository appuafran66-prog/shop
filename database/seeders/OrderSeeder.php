<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Domains\POS\Models\Order;
use App\Domains\Customer\Models\Customer;
use Carbon\Carbon;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample customers first
        $customers = [
            ['name' => 'John Doe', 'email' => 'john.doe@example.com', 'phone' => '555-0101'],
            ['name' => 'Jane Smith', 'email' => 'jane.smith@example.com', 'phone' => '555-0102'],
            ['name' => 'Bob Johnson', 'email' => 'bob.johnson@example.com', 'phone' => '555-0103'],
            ['name' => 'Alice Brown', 'email' => 'alice.brown@example.com', 'phone' => '555-0104'],
            ['name' => 'Charlie Wilson', 'email' => 'charlie.wilson@example.com', 'phone' => '555-0105'],
        ];

        $createdCustomers = [];
        foreach ($customers as $customerData) {
            $createdCustomers[] = Customer::firstOrCreate(
                ['email' => $customerData['email']],
                $customerData
            );
        }

        // Create sample orders
        $orders = [
            [
                'order_number' => 'ORD-' . str_pad(1, 6, '0', STR_PAD_LEFT),
                'customer_guest_id' => $createdCustomers[0]->id,
                'subtotal' => 80.00,
                'tax' => 5.50,
                'discount' => 0,
                'total' => 85.50,
                'status' => 'completed',
                'payment_status' => 'paid',
                'created_at' => Carbon::today()->setTime(10, 42),
            ],
            [
                'order_number' => 'ORD-' . str_pad(2, 6, '0', STR_PAD_LEFT),
                'customer_guest_id' => $createdCustomers[1]->id,
                'subtotal' => 142.50,
                'tax' => 9.75,
                'discount' => 0,
                'total' => 152.25,
                'status' => 'completed',
                'payment_status' => 'paid',
                'created_at' => Carbon::today()->setTime(10, 36),
            ],
            [
                'order_number' => 'ORD-' . str_pad(3, 6, '0', STR_PAD_LEFT),
                'customer_guest_id' => $createdCustomers[2]->id,
                'subtotal' => 63.00,
                'tax' => 4.40,
                'discount' => 0,
                'total' => 67.40,
                'status' => 'pending',
                'payment_status' => 'pending',
                'created_at' => Carbon::today()->setTime(10, 28),
            ],
            [
                'order_number' => 'ORD-' . str_pad(4, 6, '0', STR_PAD_LEFT),
                'customer_guest_id' => $createdCustomers[3]->id,
                'subtotal' => 229.00,
                'tax' => 16.00,
                'discount' => 0,
                'total' => 245.00,
                'status' => 'completed',
                'payment_status' => 'paid',
                'created_at' => Carbon::today()->setTime(9, 42),
            ],
            [
                'order_number' => 'ORD-' . str_pad(5, 6, '0', STR_PAD_LEFT),
                'customer_guest_id' => $createdCustomers[4]->id,
                'subtotal' => 84.10,
                'tax' => 5.85,
                'discount' => 0,
                'total' => 89.95,
                'status' => 'cancelled',
                'payment_status' => 'unpaid',
                'created_at' => Carbon::today()->setTime(9, 23),
            ],
        ];

        foreach ($orders as $orderData) {
            Order::firstOrCreate(
                ['order_number' => $orderData['order_number']],
                $orderData
            );
        }
    }
}
