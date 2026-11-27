<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement([
                'Order Issues',
                'Product Inquiry',
                'Payment Issues',
                'Delivery Issues',
                'Returns and Refunds',
            ]),
            'description' => fake()->sentence(),
            'is_active' => true,
        ];
    }
}