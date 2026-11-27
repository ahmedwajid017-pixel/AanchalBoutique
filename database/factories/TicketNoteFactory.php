<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TicketNoteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'note' => fake()->paragraph(),
            'is_internal' => fake()->boolean(20),
        ];
    }
}