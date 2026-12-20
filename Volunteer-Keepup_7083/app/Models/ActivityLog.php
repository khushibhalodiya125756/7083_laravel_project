<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    protected $fillable = [
        'user_id',
        'actor_name',
        'action',
        'subject_type',
        'subject_id',
        'subject_label',
        'description',
        'properties',
        'ip_address',
    ];

    protected function casts(): array
    {
        return [
            'properties' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getActionBadgeClassAttribute(): string
    {
        return match ($this->action) {
            'created', 'applied', 'approved', 'assigned' => 'success',
            'updated', 'logged_hours', 'uploaded' => 'info',
            'deleted', 'removed', 'unassigned' => 'danger',
            'bulk_action', 'exported' => 'warning',
            default => 'secondary',
        };
    }
}
