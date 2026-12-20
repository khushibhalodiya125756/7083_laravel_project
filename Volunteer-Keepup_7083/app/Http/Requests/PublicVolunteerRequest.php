<?php

namespace App\Http\Requests;

class PublicVolunteerRequest extends VolunteerRequest
{
    /**
     * Allow unauthenticated visitors to submit volunteer applications.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation rules for public self-registration (status and joining_date are set server-side).
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return static::sharedFieldRules();
    }
}
