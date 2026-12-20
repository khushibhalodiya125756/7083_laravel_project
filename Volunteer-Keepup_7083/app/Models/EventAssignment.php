<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventAssignment extends Model
{
    public const STATUSES = [
        'Assigned',
        'Confirmed',
        'Completed',
        'Cancelled',
    ];

    public const ROLES = [
        'Team Lead',
        'Coordinator',
        'Medical Responder',
        'Logistics Support',
        'Community Guide',
        'General Volunteer',
    ];

    protected $fillable = [
        'event_id',
        'volunteer_id',
        'user_id',
        'role',
        'status',
        'notes',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function volunteer(): BelongsTo
    {
        return $this->belongsTo(Volunteer::class);
    }

    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'Confirmed', 'Completed' => 'success',
            'Assigned' => 'info',
            'Cancelled' => 'danger',
            default => 'secondary',
        };
    }
}
