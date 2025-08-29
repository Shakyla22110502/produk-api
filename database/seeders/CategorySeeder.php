<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        Category::create([
            'name' => 'Pakaian',
            'code' => 'PAKAIAN',
            'is_active' => true
        ]);

        Category::create([
            'name' => 'Elektronik',
            'code' => 'ELEKTRONIK',
            'is_active' => true
        ]);
        Category::create([
            'name' => 'Makanan',
            'code' => 'MAKANAN',
            'is_active' => true
        ]);
        
    }
}

