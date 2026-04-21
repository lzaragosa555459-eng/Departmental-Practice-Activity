<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RiceCategory;

class RiceCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Premium Rice',
            'Jasmine Rice',
            'Dinorado Rice',
            'Sinandomeng Rice',
            'Brown Rice',
            'Sticky Rice',
        ];

        foreach ($categories as $category) {
            RiceCategory::create([
                'category_name' => $category,
            ]);
        }
    }
}