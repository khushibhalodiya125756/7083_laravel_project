<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class VolunteerCertification extends Model
{
    protected $fillable = [
        'volunteer_id',
        'user_id',
        'title',
        'issuer',
        'credential_number',
        'issued_date',
        'expiry_date',
        'document_path',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'issued_date' => 'date',
            'expiry_date' => 'date',
        ];
    }

    public function volunteer(): BelongsTo
    {
        return $this->belongsTo(Volunteer::class);
    }

    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopeExpiringSoon(Builder $query, int $days = 30): Builder
    {
        return $query->whereNotNull('expiry_date')
            ->whereDate('expiry_date', '<=', now()->addDays($days)->toDateString());
    }

    public function getComplianceStatusAttribute(): string
    {
        if (! $this->expiry_date) {
            return 'Valid';
        }

        if ($this->expiry_date->isBefore(today())) {
            return 'Expired';
        }

        if ($this->expiry_date->lte(today()->addDays(30))) {
            return 'Expiring Soon';
        }

        return 'Valid';
    }

    public function getComplianceBadgeClassAttribute(): string
    {
        return match ($this->compliance_status) {
            'Expired' => 'danger',
            'Expiring Soon' => 'warning',
            default => 'success',
        };
    }

    public function getDocumentUrlAttribute(): ?string
    {
        if (! $this->document_path || ! Storage::disk('public')->exists($this->document_path)) {
            return null;
        }

        return asset('storage/'.$this->document_path);
    }
}
