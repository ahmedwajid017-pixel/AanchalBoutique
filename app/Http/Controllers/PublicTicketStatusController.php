<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;

class PublicTicketStatusController extends Controller
{
    public function index()
    {
        return view('public.ticket-status');
    }

    public function search(Request $request)
    {
        $request->validate([
            'token' => ['required', 'string', 'size:40'],
        ]);

        $ticket = Ticket::where('public_token', $request->token)
            ->first();

        if (!$ticket) {
            return back()
                ->withInput()
                ->withErrors(['token' => 'Invalid ticket token. Please check and try again.']);
        }

        return view('public.ticket-status', compact('ticket'));
    }
}