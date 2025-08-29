<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition()
    {
        return [
            'category_id' => Category::inRandomOrder()->first()->id ?? Category::factory(),
            'name' => $this->faker->words(2, true),
            'code' => $this->faker->unique()->bothify('PROD###'),
            'is_active' => $this->faker->boolean(),
            'user_created_id' => User::inRandomOrder()->first()->id ?? User::factory(),
            'img_url' => $this->faker->imageUrl(),
        ];
    }
}
