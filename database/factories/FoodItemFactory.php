<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\FoodItem;

class FoodItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'Item',
            'description' => 'Great food item',
            'available' => boolval(true),
            'price' => mt_rand(1, 4000)
        ];
    }
}
