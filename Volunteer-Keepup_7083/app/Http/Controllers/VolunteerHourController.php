<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Volunteer;
use App\Models\VolunteerHour;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VolunteerHourController extends Controller
{
    public function index(Request $request): View
    {
        $volunteerId = $request->integer('volunteer_id') ?: null;
        $eventId = $request->integer('event_id') ?: null;

        $hoursLogs = VolunteerHour::query()
            ->with(['volunteer', 'event', 'loggedBy'])
            ->when($volunteerId, fn ($q) => $q->where('volunteer_id', $volunteerId))
            ->when($eventId, fn ($q) => $q->where('event_id', $eventId))
            ->latest('log_date')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        $totalHours = (float) VolunteerHour::query()
            ->when($volunteerId, fn ($q) => $q->where('volunteer_id', $volunteerId))
            ->when($eventId, fn ($q) => $q->where('event_id', $eventId))
            ->sum('hours');

        $leaderboard = Volunteer::query()
            ->withSum('hours', 'hours')
            ->get()
            ->filter(fn (Volunteer $v): bool => (float) ($v->hours_sum_hours ?? 0) > 0)
            ->sortByDesc('hours_sum_hours')
            ->take(5)
            ->values();

        $volunteers = Volunteer::query()->orderBy('full_name')->get(['id', 'volunteer_code', 'full_name']);
        $events = Event::query()->orderByDesc('event_date')->get(['id', 'event_code', 'title']);

        return view('hours.index', compact(
            'hoursLogs',
            'totalHours',
            'leaderboard',
            'volunteers',
            'events',
            'volunteerId',
            'eventId',
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'volunteer_id' => ['required', 'integer', 'exists:volunteers,id'],
            'event_id' => ['nullable', 'integer', 'exists:events,id'],
            'log_date' => ['required', 'date', 'before_or_equal:today'],
            'hours' => ['required', 'numeric', 'min:0.25', 'max:24'],
            'activity' => ['required', 'string', 'min:2', 'max:150'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'verified' => ['nullable', 'boolean'],
        ]);

        $hourLog = VolunteerHour::query()->create([
            'volunteer_id' => $validated['volunteer_id'],
            'event_id' => $validated['event_id'] ?? null,
            'user_id' => $request->user()?->id,
            'log_date' => $validated['log_date'],
            'hours' => $validated['hours'],
            'activity' => trim($validated['activity']),
            'notes' => isset($validated['notes']) ? trim((string) $validated['notes']) : null,
            'verified' => $request->boolean('verified', true),
        ]);

        $volunteer = Volunteer::query()->find($hourLog->volunteer_id);

        ActivityLogger::forModel(
            action: 'logged_hours',
            subject: $volunteer ?? $hourLog,
            label: $volunteer ? "{$volunteer->full_name} ({$volunteer->volunteer_code})" : 'Hours Log',
            description: "Logged {$hourLog->hours} hrs for ".($volunteer?->full_name ?? 'volunteer')." ({$hourLog->activity}).",
            properties: ['hours' => (float) $hourLog->hours, 'event_id' => $hourLog->event_id],
        );

        return back()->with('success', "Logged {$hourLog->hours} service hours for ".($volunteer?->full_name ?? 'volunteer').'.');
    }

    public function destroy(VolunteerHour $hour): RedirectResponse
    {
        $volunteer = $hour->volunteer;
        $loggedHours = $hour->hours;
        $hour->delete();

        if ($volunteer) {
            ActivityLogger::forModel(
                action: 'removed',
                subject: $volunteer,
                label: "{$volunteer->full_name} ({$volunteer->volunteer_code})",
                description: "Removed {$loggedHours} logged service hours from {$volunteer->full_name}.",
            );
        }

        return back()->with('success', 'Service hour entry removed.');
    }
}
