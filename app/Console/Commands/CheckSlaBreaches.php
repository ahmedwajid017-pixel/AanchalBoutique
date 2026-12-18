<?php

namespace App\Console\Commands;

use App\Mail\SlaEscalationMail;
use App\Models\Ticket;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

#[Signature('app:check-sla-breaches')]
#[Description('Check tickets approaching their SLA deadlines and queue escalation emails')]
class CheckSlaBreaches extends Command
{
    public function handle(): int
    {
        $now = now();
        $warningTime = $now->copy()->addHour();

        $tickets = Ticket::with('assignedAgent')
            ->whereIn('status', [
                'open',
                'in_progress',
                'waiting_for_customer',
            ])
            ->whereBetween('sla_deadline', [$now, $warningTime])
            ->whereNull('sla_escalation_sent_at')
            ->whereNotNull('assigned_to')
            ->get();

        foreach ($tickets as $ticket) {
            $agent = $ticket->assignedAgent;

            if (!$agent || !$agent->email) {
                Log::warning('SLA escalation skipped: assigned agent or email missing.', [
                    'ticket_id' => $ticket->id,
                ]);

                continue;
            }

            Mail::to($agent->email)->queue(
                new SlaEscalationMail($ticket)
            );

            $ticket->update([
                'sla_escalation_sent_at' => now(),
            ]);

            Log::info('SLA escalation email queued.', [
                'ticket_id' => $ticket->id,
                'ticket_number' => $ticket->ticket_number,
                'agent_email' => $agent->email,
                'sla_deadline' => $ticket->sla_deadline,
            ]);

            $this->info("Escalation queued for {$ticket->ticket_number}");
        }

        $this->info("SLA check completed. {$tickets->count()} tickets found.");

        return self::SUCCESS;
    }
}