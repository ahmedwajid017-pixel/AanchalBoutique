<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Ticket;
use App\Models\TicketNote;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class AanchalBoutiqueSeeder extends Seeder
{
    public function run(): void
    {
        // Create owner
        User::factory()->create([
            'name' => 'Aanchal Owner',
            'email' => 'owner@aanchal.test',
            'password' => Hash::make('password'),
            'role' => 'owner',
        ]);

        // Create staff members
        User::factory(2)->create([
            'role' => 'staff',
        ]);

        // Create customers
        $customers = User::factory(7)->create([
            'role' => 'customer',
        ]);

        // Create five categories
        $categories = collect([
            ['name' => 'Order Issues', 'description' => 'Questions about customer orders'],
            ['name' => 'Product Inquiry', 'description' => 'Questions about boutique products'],
            ['name' => 'Payment Issues', 'description' => 'Payment and billing problems'],
            ['name' => 'Delivery Issues', 'description' => 'Shipping and delivery problems'],
            ['name' => 'Returns and Refunds', 'description' => 'Product returns and refund requests'],
        ])->map(fn ($category) => Category::create($category));

        // Generate 50 tickets
        for ($i = 0; $i < 50; $i++) {

            $createdAt = Carbon::now()->subDays(rand(0, 60));

            $ticket = Ticket::factory()->create([
                'user_id' => $customers->random()->id,
                'category_id' => $categories->random()->id,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            // Generate 1 to 3 notes for each ticket
            $noteCount = rand(1, 3);

            for ($j = 0; $j < $noteCount; $j++) {

                TicketNote::factory()->create([
                    'ticket_id' => $ticket->id,
                    'user_id' => $customers->random()->id,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);
            }
        }
    }
}