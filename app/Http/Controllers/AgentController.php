<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketNote;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Http\Requests\UpdateTicketStatusRequest;
use App\Http\Requests\StoreTicketNoteRequest;
use App\Models\TicketStatusHistory;

class AgentController extends Controller
{
    // Display tickets assigned to the logged-in agent
    public function index(): View
    {
        $tickets = Ticket::where('assigned_to', auth()->id())
            ->with(['user', 'category'])
            ->latest()
            ->paginate(10);

        return view('agent.tickets.index', compact('tickets'));
    }

    // Display ticket details and internal notes
    public function show(Ticket $ticket): View
    {
        abort_unless($ticket->assigned_to === auth()->id(), 403);

       $ticket->load([
    'user',
    'category',
    'statusHistories.user',
]);
        $notes = $ticket->notes()
            ->where('is_internal', true)
            ->with('user')
            ->latest()
            ->get();

        return view('agent.tickets.show', compact('ticket', 'notes'));
    }

    // Update ticket status
   public function update(
    UpdateTicketStatusRequest $request,
    Ticket $ticket
): RedirectResponse {
    abort_unless($ticket->assigned_to === auth()->id(), 403);

    $oldStatus = $ticket->status;
    $newStatus = $request->validated('status');

    // Save history only when the status actually changes
    if ($oldStatus !== $newStatus) {

        $ticket->update([
            'status' => $newStatus,
        ]);

        TicketStatusHistory::create([
            'ticket_id' => $ticket->id,
            'user_id' => auth()->id(),
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
        ]);
    }

    return redirect()
        ->route('agent.tickets.show', $ticket)
        ->with('success', 'Ticket status updated successfully.');
}
    // Add an internal note
    public function storeNote(
        StoreTicketNoteRequest $request,
        Ticket $ticket
    ): RedirectResponse {
        abort_unless($ticket->assigned_to === auth()->id(), 403);

        TicketNote::create([
            'ticket_id' => $ticket->id,
            'user_id' => auth()->id(),
            'note' => $request->validated('note'),
            'is_internal' => true,
        ]);

        return redirect()
            ->route('agent.tickets.show', $ticket)
            ->with('success', 'Internal note added successfully.');
    }
}