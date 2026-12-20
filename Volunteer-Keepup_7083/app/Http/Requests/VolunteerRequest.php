<?php

namespace App\Http\Requests;

use App\Models\Volunteer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VolunteerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Normalize request inputs before validation runs.
     */
    protected function prepareForValidation(): void
    {
        $skills = collect(explode(',', (string) $this->input('skills', '')))
            ->map(fn (string $skill): string => trim($skill))
            ->filter()
            ->unique(fn (string $skill): string => mb_strtolower($skill))
            ->implode(', ');

        $this->merge([
            'full_name' => trim((string) $this->input('full_name', '')),
            'email' => mb_strtolower(trim((string) $this->input('email', ''))),
            'phone' => trim((string) $this->input('phone', '')),
            'address' => trim((string) $this->input('address', '')),
            'city' => trim((string) $this->input('city', '')),
            'state' => trim((string) $this->input('state', '')),
            'postal_code' => trim((string) $this->input('postal_code', '')),
            'skills' => $skills,
            'notes' => $this->filled('notes') ? trim((string) $this->input('notes')) : null,
        ]);
    }

    /**
     * Shared validation rules reused across admin CRUD and public self-registration.
     *
     * @return array<string, mixed>
     */
    public static function sharedFieldRules(mixed $ignoreVolunteer = null): array
    {
        return [
            'full_name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => [
                'required',
                'string',
                'email:rfc',
                'max:150',
                Rule::unique('volunteers', 'email')->ignore($ignoreVolunteer),
            ],
            'phone' => [
                'required',
                'string',
                'max:25',
                'regex:/^(?=(?:.*\d){7,15})[0-9+\-\s().]{7,25}$/',
            ],
            'gender' => ['required', Rule::in(Volunteer::GENDERS)],
            'date_of_birth' => ['required', 'date', 'before:today', 'after:1900-01-01'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'string', 'max:20', 'regex:/^[A-Za-z0-9\-\s]{3,20}$/'],
            'skills' => ['required', 'string', 'max:500'],
            'availability' => ['required', Rule::in(Volunteer::AVAILABILITIES)],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * Get the validation rules that apply to the admin request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return array_merge(static::sharedFieldRules($this->route('volunteer')), [
            'joining_date' => ['required', 'date', 'after_or_equal:1950-01-01'],
            'status' => ['required', Rule::in(Volunteer::STATUSES)],
            'remove_photo' => ['nullable', 'boolean'],
        ]);
    }

    /**
     * Custom validation error messages for clearer feedback.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'phone.regex' => 'Enter a valid Indian or international mobile number (7 to 15 digits, e.g. +91 98765 43210).',
            'postal_code.regex' => 'PIN code must be valid (e.g. 6-digit Indian PIN like 380009).',
            'profile_photo.image' => 'Profile photo must be a valid image file (JPG, PNG, or WEBP).',
            'profile_photo.max' => 'Profile photo must not exceed 2 MB.',
            'date_of_birth.before' => 'Date of birth must be in the past.',
        ];
    }
}
