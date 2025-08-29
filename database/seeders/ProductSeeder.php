<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run()
    {
        Product::create([
            'category_id' => 1,
            'name' => 'Baju Katun',
            'code' => 'BJ001',
            'is_active' => true,
            'user_created_id' => 1, // pastikan user dengan id 1 ada
            'img_url' => null,
        ]);
    }
}

