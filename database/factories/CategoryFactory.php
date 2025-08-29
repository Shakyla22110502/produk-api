<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFactory extends Factory
{
    public function definition()
    {
        return [
            'name' => $this->faker->word(),
            'code' => $this->faker->unique()->bothify('CAT###'),
            'is_active' => $this->faker->boolean(),
        ];
    }
}
