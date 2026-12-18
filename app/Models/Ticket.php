<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'subject',
        'description',
        'assigned_to',
        'status',
        'priority',
        'ticket_number',
        'public_token',
        'sla_deadline',
    ];

    protected $casts = [
        'sla_deadline' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function notes(): HasMany
    {
        return $this->hasMany(TicketNote::class);
    }

    public function assignedAgent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(TicketStatusHistory::class);
    }

    public static function slaHours(string $priority): int
    {
        return match ($priority) {
            'urgent' => 2,
            'high' => 4,
            'medium' => 12,
            'low' => 24,
            default => 24,
        };
    }

    public function calculateSlaDeadline(): \Illuminate\Support\Carbon
    {
        return now()->addHours(
            self::slaHours($this->priority ?? 'low')
        );
    }

    protected static function booted(): void
    {
        static::creating(function ($ticket) {
            if (empty($ticket->public_token)) {
                $ticket->public_token = Str::random(40);
            }

            if (empty($ticket->sla_deadline)) {
                $ticket->sla_deadline = $ticket->calculateSlaDeadline();
            }
        });
    }
}