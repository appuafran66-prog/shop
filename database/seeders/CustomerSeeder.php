<?php

namespace Database\Seeders;

use App\Domains\Customer\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            [
                'name' => 'John Doe',
                'email' => 'john.doe@email.com',
                'phone' => '+1 234-567-8901',
                'tier' => 'gold',
                'loyalty_points' => 245,
                'total_spent' => 2450.75,
                'total_orders' => 15,
                'last_visit_at' => now()->subDays(2),
                'created_at' => now()->subMonths(8),
                'updated_at' => now()->subDays(2),
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane.smith@email.com',
                'phone' => '+1 234-567-8902',
                'tier' => 'silver',
                'loyalty_points' => 189,
                'total_spent' => 1990.50,
                'total_orders' => 12,
                'last_visit_at' => now()->subDays(5),
                'created_at' => now()->subMonths(6),
                'updated_at' => now()->subDays(5),
            ],
            [
                'name' => 'Bob Johnson',
                'email' => 'bob.johnson@email.com',
                'phone' => '+1 234-567-8903',
                'tier' => 'bronze',
                'loyalty_points' => 75,
                'total_spent' => 750.25,
                'total_orders' => 8,
                'last_visit_at' => now()->subDays(1),
                'created_at' => now()->subMonths(3),
                'updated_at' => now()->subDays(1),
            ],
            [
                'name' => 'Alice Brown',
                'email' => 'alice.brown@email.com',
                'phone' => '+1 234-567-8904',
                'tier' => 'platinum',
                'loyalty_points' => 325,
                'total_spent' => 3250.00,
                'total_orders' => 22,
                'last_visit_at' => now()->subDays(3),
                'created_at' => now()->subMonths(12),
                'updated_at' => now()->subDays(3),
            ],
        ];

        foreach ($customers as $customer) {
            Customer::updateOrCreate(
                ['email' => $customer['email']],
                $customer
            );
        }
    }
}
