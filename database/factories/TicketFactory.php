<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TicketFactory extends Factory
{
    public function definition(): array
    {
        return [
            'subject' => fake()->randomElement([
                'Order not received',
                'Product size inquiry',
                'Payment confirmation required',
                'Request for refund',
                'Wrong item delivered',
                'Product availability inquiry',
                'Order cancellation request',
            ]),
            'description' => fake()->paragraph(),
            'status' => fake()->randomElement([
                'open',
                'in_progress',
                'waiting_for_customer',
                'resolved',
                'closed',
            ]),
            'priority' => fake()->randomElement([
                'low',
                'medium',
                'high',
                'urgent',
            ]),
            'ticket_number' => 'ANCH-' . fake()->unique()->numerify('#####'),
        ];
    }
}