<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RiceProduct;

class RiceProductSeeder extends Seeder
{
    public function run(): void
    {
        RiceProduct::create([
            'rice_code' => 'RICE-001',
            'category_id' => 1,
            'rice_name' => 'Premium Jasmine Rice',
            'description' => 'High quality jasmine rice',
            'stock_quantity' => 100,
            'price_per_kilo' => 60.00,
            'weight_per_sack' => 50.00,
            'sack_price' => 3000.00,
            'status' => 'available',
        ]);

        RiceProduct::create([
            'rice_code' => 'RICE-002',
            'category_id' => 2,
            'rice_name' => 'Brown Rice',
            'description' => 'Healthy brown rice',
            'stock_quantity' => 80,
            'price_per_kilo' => 55.00,
            'weight_per_sack' => 50.00,
            'sack_price' => 2750.00,
            'status' => 'available',
        ]);
    }
}