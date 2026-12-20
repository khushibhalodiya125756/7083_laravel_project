<?php

namespace App\Models;

use App\Models\Concerns\GeneratesSequentialCode;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class Event extends Model
{
    use GeneratesSequentialCode;
    use HasFactory;

    public const CATEGORIES = [
        'Community Outreach',
        'Health & Medical',
        'Disaster Relief',
        'Food & Shelter',
        'Education & Youth',
        'Fundraising',
        'Logistics & Ops',
    ];

    public const STATUSES = [
        'Upcoming',
        'Ongoing',
        'Completed',
        'Cancelled',
    ];

    protected $fillable = [
        'user_id',
        'event_code',
        'title',
        'category',
        'description',
        'location',
        'city',
        'event_date',
        'start_time',
        'end_time',
        'required_skills',
        'capacity',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'capacity' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Event $event): void {
            if (empty($event->event_code)) {
                $event->event_code = static::generateEventCode();
            }
        });
    }

    public static function generateEventCode(): string
    {
        return static::generateSequentialCode('EVT', 'event_code');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(EventAssignment::class);
    }

    public function volunteers(): BelongsToMany
    {
        return $this->belongsToMany(Volunteer::class, 'event_assignments')
            ->withPivot(['id', 'role', 'status', 'notes'])
            ->withTimestamps();
    }

    public function hours(): HasMany
    {
        return $this->hasMany(VolunteerHour::class);
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        $search = trim((string) ($filters['search'] ?? ''));
        if ($search !== '') {
            $like = '%'.$search.'%';
            $query->where(function (Builder $sub) use ($like): void {
                $sub->where('title', 'like', $like)
                    ->orWhere('event_code', 'like', $like)
                    ->orWhere('location', 'like', $like)
                    ->orWhere('city', 'like', $like)
                    ->orWhere('required_skills', 'like', $like);
            });
        }

        if (! empty($filters['category'])) {
            $query->where('category', $filters['category']);
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['city'])) {
            $query->where('city', $filters['city']);
        }

        return $query;
    }

    /**
     * @return list<string>
     */
    public function getRequiredSkillsListAttribute(): array
    {
        return array_values(array_filter(
            array_map('trim', explode(',', (string) $this->required_skills)),
            fn (string $item): bool => $item !== ''
        ));
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'Upcoming' => 'info',
            'Ongoing' => 'success',
            'Completed' => 'secondary',
            'Cancelled' => 'danger',
            default => 'primary',
        };
    }

    /**
     * Check whether a volunteer already has an overlapping active shift on this event's date/time.
     */
    public function hasScheduleConflictFor(Volunteer $volunteer): bool
    {
        return EventAssignment::query()
            ->where('volunteer_id', $volunteer->id)
            ->where('event_id', '!=', $this->id)
            ->whereNotIn('status', ['Cancelled'])
            ->whereHas('event', function (Builder $query): void {
                $query->whereDate('event_date', $this->event_date->toDateString())
                    ->whereNotIn('status', ['Cancelled'])
                    ->where('start_time', '<', $this->end_time)
                    ->where('end_time', '>', $this->start_time);
            })
            ->exists();
    }

    /**
     * Rank unassigned active volunteers by matching required skills and city.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function suggestMatchingVolunteers(int $limit = 6): Collection
    {
        $assignedIds = $this->assignments()->pluck('volunteer_id')->all();
        $requiredLower = collect($this->required_skills_list)
            ->map(fn (string $skill): string => mb_strtolower($skill));

        $conflictingVolunteerIds = EventAssignment::query()
            ->where('event_id', '!=', $this->id)
            ->whereNotIn('status', ['Cancelled'])
            ->whereHas('event', function (Builder $query): void {
                $query->whereDate('event_date', $this->event_date->toDateString())
                    ->whereNotIn('status', ['Cancelled'])
                    ->where('start_time', '<', $this->end_time)
                    ->where('end_time', '>', $this->start_time);
            })
            ->pluck('volunteer_id')
            ->unique()
            ->all();

        return Volunteer::query()
            ->where('status', 'Active')
            ->whereNotIn('id', $assignedIds)
            ->get()
            ->map(function (Volunteer $volunteer) use ($requiredLower, $conflictingVolunteerIds): array {
                $volunteerSkills = collect($volunteer->skills_list);
                $matched = $volunteerSkills->filter(
                    fn (string $skill): bool => $requiredLower->contains(mb_strtolower($skill))
                )->values()->all();

                $sameCity = strcasecmp((string) $volunteer->city, (string) $this->city) === 0;
                $hasConflict = in_array($volunteer->id, $conflictingVolunteerIds, true);
                $score = (count($matched) * 3) + ($sameCity ? 2 : 0) - ($hasConflict ? 10 : 0);

                return [
                    'volunteer' => $volunteer,
                    'matched_skills' => $matched,
                    'same_city' => $sameCity,
                    'has_conflict' => $hasConflict,
                    'score' => $score,
                ];
            })
            ->sortByDesc('score')
            ->take($limit)
            ->values();
    }
}
