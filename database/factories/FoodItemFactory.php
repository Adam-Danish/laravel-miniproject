<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Stall;
use Illuminate\Database\Eloquent\Factories\Factory;

class FoodItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'stall_id' => Stall::factory(),
            'category_id' => Category::factory(),
            'name' => fake()->words(2, true),
            'description' => fake()->sentence(),
            'price' => 6.50,
            'availability' => true
        ];
    }
}
