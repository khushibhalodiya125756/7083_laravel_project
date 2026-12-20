<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VolunteerHour extends Model
{
    protected $fillable = [
        'volunteer_id',
        'event_id',
        'user_id',
        'log_date',
        'hours',
        'activity',
        'notes',
        'verified',
    ];

    protected function casts(): array
    {
        return [
            'log_date' => 'date',
            'hours' => 'decimal:2',
            'verified' => 'boolean',
        ];
    }

    public function volunteer(): BelongsTo
    {
        return $this->belongsTo(Volunteer::class);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function loggedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
