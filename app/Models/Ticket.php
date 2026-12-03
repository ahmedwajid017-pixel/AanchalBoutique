<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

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
}
