<?php

namespace App\Http\Controllers;

use App\Http\Requests\EventRequest;
use App\Mail\EventAssignedMail;
use App\Models\Event;
use App\Models\EventAssignment;
use App\Models\Volunteer;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'category', 'status', 'city']);

        $events = Event::query()
            ->filter($filters)
            ->withCount(['assignments as active_assignments_count' => fn ($q) => $q->where('status', '!=', 'Cancelled')])
            ->orderBy('event_date')
            ->orderBy('start_time')
            ->paginate(9)
            ->withQueryString();

        $cities = Event::query()->distinct()->orderBy('city')->pluck('city');
        $categories = Event::CATEGORIES;
        $statuses = Event::STATUSES;

        return view('events.index', compact('events', 'filters', 'cities', 'categories', 'statuses'));
    }

    public function create(): View
    {
        return view('events.create', [
            'nextEventCode' => Event::generateEventCode(),
            'categories' => Event::CATEGORIES,
            'statuses' => Event::STATUSES,
            'suggestedSkills' => Volunteer::SUGGESTED_SKILLS,
        ]);
    }

    public function store(EventRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()?->id;

        $event = Event::query()->create($data);

        ActivityLogger::forModel(
            action: 'created',
            subject: $event,
            label: "{$event->title} ({$event->event_code})",
            description: "Created event {$event->title} scheduled on {$event->event_date->format('M d, Y')} in {$event->city}.",
        );

        return redirect()
            ->route('events.show', $event)
            ->with('success', "Event {$event->title} ({$event->event_code}) created successfully.");
    }

    public function show(Event $event): View
    {
        $event->loadMissing([
            'createdBy',
            'assignments' => fn ($q) => $q->with('volunteer')->latest(),
            'hours' => fn ($q) => $q->with('volunteer')->latest('log_date'),
        ]);

        $assignedIds = $event->assignments->pluck('volunteer_id')->all();
        $suggestedMatches = $event->suggestMatchingVolunteers(6);

        $availableVolunteers = Volunteer::query()
            ->where('status', 'Active')
            ->whereNotIn('id', $assignedIds)
            ->orderBy('full_name')
            ->get(['id', 'volunteer_code', 'full_name', 'city', 'skills', 'availability']);

        $activeCount = $event->assignments->where('status', '!=', 'Cancelled')->count();
        $totalEventHours = (float) $event->hours->sum('hours');

        return view('events.show', [
            'event' => $event,
            'suggestedMatches' => $suggestedMatches,
            'availableVolunteers' => $availableVolunteers,
            'activeCount' => $activeCount,
            'totalEventHours' => $totalEventHours,
            'assignmentRoles' => EventAssignment::ROLES,
            'assignmentStatuses' => EventAssignment::STATUSES,
        ]);
    }

    public function edit(Event $event): View
    {
        return view('events.edit', [
            'event' => $event,
            'categories' => Event::CATEGORIES,
            'statuses' => Event::STATUSES,
            'suggestedSkills' => Volunteer::SUGGESTED_SKILLS,
        ]);
    }

    public function update(EventRequest $request, Event $event): RedirectResponse
    {
        $event->update($request->validated());

        ActivityLogger::forModel(
            action: 'updated',
            subject: $event,
            label: "{$event->title} ({$event->event_code})",
            description: "Updated event {$event->title} ({$event->event_code}).",
        );

        return redirect()
            ->route('events.show', $event)
            ->with('success', "Event {$event->title} updated successfully.");
    }

    public function destroy(Request $request, Event $event): RedirectResponse
    {
        abort_unless($request->user()?->isSuperAdmin(), 403, 'Only Super Administrators may delete events.');

        $title = $event->title;
        $code = $event->event_code;
        $id = $event->id;

        $event->delete();

        ActivityLogger::log(
            action: 'deleted',
            subjectType: 'Event',
            subjectId: $id,
            subjectLabel: "{$title} ({$code})",
            description: "Deleted event {$title} ({$code}).",
        );

        return redirect()
            ->route('events.index')
            ->with('success', "Event {$title} ({$code}) has been removed.");
    }

    /**
     * Assign a volunteer to an event with capacity and schedule-conflict guards.
     */
    public function assign(Request $request, Event $event): RedirectResponse
    {
        $validated = $request->validate([
            'volunteer_id' => ['required', 'integer', 'exists:volunteers,id'],
            'role' => ['required', Rule::in(EventAssignment::ROLES)],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $volunteer = Volunteer::query()->findOrFail($validated['volunteer_id']);

        if ($volunteer->status !== 'Active') {
            return back()->with('error', "Only Active volunteers can be assigned to shifts ({$volunteer->full_name} is {$volunteer->status}).");
        }

        $alreadyAssigned = $event->assignments()->where('volunteer_id', $volunteer->id)->exists();
        if ($alreadyAssigned) {
            return back()->with('error', "{$volunteer->full_name} is already assigned to this event.");
        }

        $activeCount = $event->assignments()->where('status', '!=', 'Cancelled')->count();
        if ($activeCount >= $event->capacity) {
            return back()->with('error', "This event has reached full capacity ({$event->capacity} volunteers).");
        }

        if ($event->hasScheduleConflictFor($volunteer)) {
            return back()->with('error', "Schedule conflict detected: {$volunteer->full_name} already has an overlapping shift on {$event->event_date->format('M d, Y')}.");
        }

        $assignment = EventAssignment::query()->create([
            'event_id' => $event->id,
            'volunteer_id' => $volunteer->id,
            'user_id' => $request->user()?->id,
            'role' => $validated['role'],
            'status' => 'Assigned',
            'notes' => $validated['notes'] ?? null,
        ]);

        ActivityLogger::forModel(
            action: 'assigned',
            subject: $event,
            label: "{$event->title} <- {$volunteer->full_name}",
            description: "Assigned {$volunteer->full_name} ({$volunteer->volunteer_code}) as {$assignment->role} for {$event->title}.",
            properties: ['volunteer_id' => $volunteer->id, 'role' => $assignment->role],
        );

        try {
            Mail::to($volunteer->email)->send(new EventAssignedMail($volunteer, $event, $assignment));
        } catch (Throwable $exception) {
            report($exception);
        }

        return back()->with('success', "{$volunteer->full_name} assigned to {$event->title} as {$assignment->role}.");
    }

    public function updateAssignment(Request $request, Event $event, EventAssignment $assignment): RedirectResponse
    {
        abort_unless($assignment->event_id === $event->id, 404);

        $validated = $request->validate([
            'role' => ['required', Rule::in(EventAssignment::ROLES)],
            'status' => ['required', Rule::in(EventAssignment::STATUSES)],
        ]);

        $assignment->update($validated);

        ActivityLogger::forModel(
            action: 'updated',
            subject: $event,
            label: "{$event->title} ({$assignment->volunteer?->full_name})",
            description: "Updated shift assignment for {$assignment->volunteer?->full_name} to {$assignment->status} ({$assignment->role}).",
        );

        return back()->with('success', 'Shift assignment updated.');
    }

    public function unassign(Event $event, EventAssignment $assignment): RedirectResponse
    {
        abort_unless($assignment->event_id === $event->id, 404);

        $volunteerName = $assignment->volunteer?->full_name ?? 'Volunteer';
        $assignment->delete();

        ActivityLogger::forModel(
            action: 'unassigned',
            subject: $event,
            label: "{$event->title} - {$volunteerName}",
            description: "Removed {$volunteerName} from {$event->title}.",
        );

        return back()->with('success', "{$volunteerName} removed from {$event->title}.");
    }
}
