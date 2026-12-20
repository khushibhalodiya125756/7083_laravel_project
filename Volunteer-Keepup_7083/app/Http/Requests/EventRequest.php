<?php

namespace App\Http\Requests;

use App\Models\Event;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $skills = collect(explode(',', (string) $this->input('required_skills', '')))
            ->map(fn (string $skill): string => trim($skill))
            ->filter()
            ->unique(fn (string $skill): string => mb_strtolower($skill))
            ->implode(', ');

        $this->merge([
            'title' => trim((string) $this->input('title', '')),
            'location' => trim((string) $this->input('location', '')),
            'city' => trim((string) $this->input('city', '')),
            'start_time' => substr(trim((string) $this->input('start_time', '')), 0, 5),
            'end_time' => substr(trim((string) $this->input('end_time', '')), 0, 5),
            'required_skills' => $skills !== '' ? $skills : null,
            'description' => $this->filled('description') ? trim((string) $this->input('description')) : null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:3', 'max:150'],
            'category' => ['required', Rule::in(Event::CATEGORIES)],
            'description' => ['nullable', 'string', 'max:3000'],
            'location' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'event_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'required_skills' => ['nullable', 'string', 'max:500'],
            'capacity' => ['required', 'integer', 'min:1', 'max:5000'],
            'status' => ['required', Rule::in(Event::STATUSES)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'end_time.after' => 'End time must be later than the start time.',
        ];
    }
}
