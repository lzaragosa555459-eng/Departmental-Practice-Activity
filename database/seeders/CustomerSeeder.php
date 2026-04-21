<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        Customer::create([
            'customer_code' => 'CUST-001',
            'full_name' => 'Juan Dela Cruz',
            'phone_number' => '09123456789',
            'address' => 'Taguig City',
        ]);

        Customer::create([
            'customer_code' => 'CUST-002',
            'full_name' => 'Maria Santos',
            'phone_number' => '09987654321',
            'address' => 'Makati City',
        ]);
    }
}