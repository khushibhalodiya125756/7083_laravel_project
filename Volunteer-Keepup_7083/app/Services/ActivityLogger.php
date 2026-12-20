<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ActivityLogger
{
    /**
     * Persist an audit activity log entry.
     *
     * @param  array<string, mixed>  $properties
     */
    public static function log(
        string $action,
        string $subjectType,
        ?int $subjectId,
        ?string $subjectLabel,
        string $description,
        array $properties = [],
        ?string $actorName = null,
        ?int $userId = null,
    ): ActivityLog {
        $user = Auth::user();

        return ActivityLog::query()->create([
            'user_id' => $userId ?? $user?->id,
            'actor_name' => $actorName ?? $user?->name ?? 'System',
            'action' => $action,
            'subject_type' => $subjectType,
            'subject_id' => $subjectId,
            'subject_label' => $subjectLabel,
            'description' => $description,
            'properties' => $properties !== [] ? $properties : null,
            'ip_address' => request()?->ip(),
        ]);
    }

    /**
     * Log an action targeting an Eloquent model instance.
     *
     * @param  array<string, mixed>  $properties
     */
    public static function forModel(
        string $action,
        Model $subject,
        ?string $label,
        string $description,
        array $properties = [],
        ?string $actorName = null,
    ): ActivityLog {
        return static::log(
            action: $action,
            subjectType: class_basename($subject),
            subjectId: $subject->getKey(),
            subjectLabel: $label,
            description: $description,
            properties: $properties,
            actorName: $actorName,
        );
    }
}
