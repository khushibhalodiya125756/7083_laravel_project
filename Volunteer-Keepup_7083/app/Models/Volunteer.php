<?php

namespace App\Models;

use App\Models\Concerns\GeneratesSequentialCode;
use Database\Factories\VolunteerFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

/**
 * Eloquent model representing a registered volunteer.
 */
class Volunteer extends Model
{
    use GeneratesSequentialCode;

    /** @use HasFactory<VolunteerFactory> */
    use HasFactory;

    public const GENDERS = [
        'Male',
        'Female',
        'Other',
    ];

    public const STATUSES = [
        'Active',
        'Inactive',
        'Pending',
    ];

    public const AVAILABILITIES = [
        'Full-Time',
        'Part-Time',
        'Weekends',
        'Weekdays',
        'Flexible',
        'On-Call',
    ];

    public const SUGGESTED_SKILLS = [
        'First Aid',
        'Event Coordination',
        'Teaching & Tutoring',
        'Logistics',
        'Fundraising',
        'Community Outreach',
        'Medical Support',
        'Counseling',
        'IT & Digital Support',
        'Food Distribution',
        'Disaster Relief',
        'Translation',
    ];

    public const INDIAN_STATES = [
        'Andhra Pradesh',
        'Arunachal Pradesh',
        'Assam',
        'Bihar',
        'Chhattisgarh',
        'Goa',
        'Gujarat',
        'Haryana',
        'Himachal Pradesh',
        'Jharkhand',
        'Karnataka',
        'Kerala',
        'Madhya Pradesh',
        'Maharashtra',
        'Manipur',
        'Meghalaya',
        'Mizoram',
        'Nagaland',
        'Odisha',
        'Punjab',
        'Rajasthan',
        'Sikkim',
        'Tamil Nadu',
        'Telangana',
        'Tripura',
        'Uttar Pradesh',
        'Uttarakhand',
        'West Bengal',
        'Andaman and Nicobar Islands',
        'Chandigarh',
        'Dadra and Nagar Haveli and Daman and Diu',
        'Delhi',
        'Jammu and Kashmir',
        'Ladakh',
        'Lakshadweep',
        'Puducherry',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'volunteer_code',
        'full_name',
        'email',
        'phone',
        'gender',
        'date_of_birth',
        'address',
        'city',
        'state',
        'postal_code',
        'skills',
        'availability',
        'joining_date',
        'status',
        'profile_photo',
        'notes',
    ];

    /**
     * Attribute type casts.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'joining_date' => 'date',
        ];
    }

    /**
     * Automatically generate a unique volunteer code before creating a record.
     */
    protected static function booted(): void
    {
        static::creating(function (Volunteer $volunteer): void {
            if (empty($volunteer->volunteer_code)) {
                $volunteer->volunteer_code = static::generateVolunteerCode();
            }
        });
    }

    /**
     * Generate the next sequential unique volunteer code (e.g. VOL-2026-0001).
     */
    public static function generateVolunteerCode(): string
    {
        return static::generateSequentialCode('VOL', 'volunteer_code');
    }

    /**
     * Administrator who registered this volunteer.
     */
    public function registeredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(EventAssignment::class);
    }

    public function events(): BelongsToMany
    {
        return $this->belongsToMany(Event::class, 'event_assignments')
            ->withPivot(['id', 'role', 'status', 'notes'])
            ->withTimestamps();
    }

    public function hours(): HasMany
    {
        return $this->hasMany(VolunteerHour::class);
    }

    public function certifications(): HasMany
    {
        return $this->hasMany(VolunteerCertification::class);
    }

    /**
     * Apply search and attribute filters to the volunteer query.
     *
     * @param  array<string, mixed>  $filters
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        $search = trim((string) ($filters['search'] ?? ''));

        if ($search !== '') {
            $query->where(function (Builder $subQuery) use ($search): void {
                $like = '%'.$search.'%';
                $subQuery->where('full_name', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('phone', 'like', $like)
                    ->orWhere('volunteer_code', 'like', $like);
            });
        }

        if (! empty($filters['gender'])) {
            $query->where('gender', $filters['gender']);
        }

        if (! empty($filters['city'])) {
            $query->where('city', $filters['city']);
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        $skill = trim((string) ($filters['skills'] ?? ''));

        if ($skill !== '') {
            $query->where('skills', 'like', '%'.$skill.'%');
        }

        return $query;
    }

    /**
     * Return volunteer skills as a clean array of trimmed labels.
     *
     * @return list<string>
     */
    public function getSkillsListAttribute(): array
    {
        return array_values(array_filter(
            array_map('trim', explode(',', (string) $this->skills)),
            fn (string $item): bool => $item !== ''
        ));
    }

    /**
     * Return up to two uppercase initials for avatar fallbacks.
     */
    public function getInitialsAttribute(): string
    {
        $parts = preg_split('/\s+/', trim((string) $this->full_name)) ?: [];
        $initials = collect($parts)
            ->filter()
            ->take(2)
            ->map(fn (string $word): string => mb_strtoupper(mb_substr($word, 0, 1)))
            ->implode('');

        return $initials !== '' ? $initials : 'V';
    }

    /**
     * Public URL to the volunteer's uploaded profile photo if present on disk.
     */
    public function getProfilePhotoUrlAttribute(): ?string
    {
        if (! $this->profile_photo) {
            return null;
        }

        if (! Storage::disk('public')->exists($this->profile_photo)) {
            return null;
        }

        return asset('storage/'.$this->profile_photo);
    }

    /**
     * Bootstrap contextual badge color corresponding to volunteer status.
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'Active' => 'success',
            'Inactive' => 'secondary',
            'Pending' => 'warning',
            default => 'info',
        };
    }

    /**
     * Calculated volunteer age in years.
     */
    public function getAgeAttribute(): ?int
    {
        return $this->date_of_birth?->age;
    }
}
