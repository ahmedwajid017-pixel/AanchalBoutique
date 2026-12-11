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
    public function assignedAgent(): \Illuminate\Database\Eloquent\Relations\BelongsTo
{
    return $this->belongsTo(User::class, 'assigned_to');
}
public function statusHistories(): \Illuminate\Database\Eloquent\Relations\HasMany
{
    return $this->hasMany(TicketStatusHistory::class);
}
protected static function booted(): void
{
    static::creating(function ($ticket) {
        if (empty($ticket->public_token)) {
            $ticket->public_token = Str::random(40);
        }

        if (empty($ticket->sla_deadline)) {
            $ticket->sla_deadline = now()->addHours(48);
        }
    });
}
protected $casts = [
    'sla_deadline' => 'datetime',
];
}
