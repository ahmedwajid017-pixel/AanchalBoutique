<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\TicketNote;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicTicketStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_ticket_status_page_loads(): void
    {
        $response = $this->get('/ticket-status');

        $response->assertStatus(200);
        $response->assertSee('Check Your Support Ticket Status');
    }

    public function test_valid_token_displays_public_ticket_information(): void
    {
        $user = \App\Models\User::factory()->create();

$category = \App\Models\Category::create([
    'name' => 'General Support',
    'description' => 'General customer support queries',
    'is_active' => true,
]);

$ticket = Ticket::factory()->create([
    'user_id' => $user->id,
    'category_id' => $category->id,
    'public_token' => str_repeat('a', 40),
    'subject' => 'Order delivery inquiry',
    'status' => 'open',
]);

        $response = $this->post('/ticket-status', [
            'token' => $ticket->public_token,
        ]);

        $response->assertStatus(200);
        $response->assertSee('Order delivery inquiry');
        $response->assertSee('Ticket Information');
        $response->assertDontSee('Internal Notes');
        $response->assertDontSee('Assigned Agent');
    }

    public function test_invalid_token_displays_friendly_error(): void
    {
        $response = $this->from('/ticket-status')->post('/ticket-status', [
            'token' => str_repeat('x', 40),
        ]);

        $response->assertRedirect('/ticket-status');
        $response->assertSessionHasErrors([
            'token' => 'Invalid ticket token. Please check and try again.',
        ]);
    }
}