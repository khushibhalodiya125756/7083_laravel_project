<?php

namespace App\Http\Controllers;

use App\Http\Requests\VolunteerRequest;
use App\Mail\VolunteerApprovedMail;
use App\Models\ActivityLog;
use App\Models\Event;
use App\Models\Volunteer;
use App\Services\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class VolunteerController extends Controller
{
    /**
     * Display a paginated, searchable, and filterable list of volunteers (with AJAX partial support).
     */
    public function index(Request $request): View|JsonResponse
    {
        $filters = $request->only(['search', 'gender', 'city', 'skills', 'status']);

        $volunteers = Volunteer::query()
            ->filter($filters)
            ->latest('joining_date')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax() || $request->boolean('partial')) {
            return response()->json([
                'html' => view('volunteers._table', compact('volunteers', 'filters'))->render(),
                'total' => $volunteers->total(),
                'export_url' => route('volunteers.export', array_filter($filters, fn ($v) => filled($v))),
                'print_url' => route('volunteers.print', array_filter($filters, fn ($v) => filled($v))),
            ]);
        }

        $cities = Volunteer::query()
            ->whereNotNull('city')
            ->where('city', '!=', '')
            ->distinct()
            ->orderBy('city')
            ->pluck('city');

        $dbSkills = Volunteer::query()
            ->pluck('skills')
            ->flatMap(fn (?string $skills): array => array_filter(
                array_map('trim', explode(',', (string) $skills))
            ));

        $skillsOptions = collect(Volunteer::SUGGESTED_SKILLS)
            ->merge($dbSkills)
            ->unique()
            ->sort()
            ->values();

        $genders = Volunteer::GENDERS;
        $statuses = Volunteer::STATUSES;

        return view('volunteers.index', compact(
            'volunteers',
            'filters',
            'cities',
            'skillsOptions',
            'genders',
            'statuses',
        ));
    }

    /**
     * Export filtered or selected volunteers as a CSV download.
     */
    public function export(Request $request): StreamedResponse
    {
        $filters = $request->only(['search', 'gender', 'city', 'skills', 'status']);
        $ids = collect(explode(',', (string) $request->input('ids', '')))
            ->filter(fn (string $id): bool => ctype_digit($id))
            ->map(fn (string $id): int => (int) $id)
            ->values()
            ->all();

        $query = Volunteer::query()
            ->when($ids !== [], fn ($q) => $q->whereIn('id', $ids))
            ->when($ids === [], fn ($q) => $q->filter($filters))
            ->orderBy('id');

        $count = (clone $query)->count();

        ActivityLogger::log(
            action: 'exported',
            subjectType: 'Volunteer',
            subjectId: null,
            subjectLabel: "CSV Export ({$count} records)",
            description: "Exported {$count} volunteer records to CSV.",
            properties: ['filters' => $filters, 'ids' => $ids],
        );

        $filename = 'volunteers-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($query): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Volunteer Code',
                'Full Name',
                'Email',
                'Phone',
                'Gender',
                'Date of Birth',
                'Address',
                'City',
                'State / UT',
                'PIN Code',
                'Skills',
                'Availability',
                'Joining Date',
                'Status',
                'Notes',
            ]);

            $query->chunk(200, function ($rows) use ($handle): void {
                foreach ($rows as $volunteer) {
                    fputcsv($handle, [
                        $this->sanitizeCsvCell($volunteer->volunteer_code),
                        $this->sanitizeCsvCell($volunteer->full_name),
                        $this->sanitizeCsvCell($volunteer->email),
                        $this->sanitizeCsvCell($volunteer->phone),
                        $this->sanitizeCsvCell($volunteer->gender),
                        $volunteer->date_of_birth?->format('Y-m-d'),
                        $this->sanitizeCsvCell($volunteer->address),
                        $this->sanitizeCsvCell($volunteer->city),
                        $this->sanitizeCsvCell($volunteer->state),
                        $this->sanitizeCsvCell($volunteer->postal_code),
                        $this->sanitizeCsvCell($volunteer->skills),
                        $this->sanitizeCsvCell($volunteer->availability),
                        $volunteer->joining_date?->format('Y-m-d'),
                        $this->sanitizeCsvCell($volunteer->status),
                        $this->sanitizeCsvCell((string) $volunteer->notes),
                    ]);
                }
            });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Render a clean print-ready volunteer roster matching current filters.
     */
    public function print(Request $request): View
    {
        $filters = $request->only(['search', 'gender', 'city', 'skills', 'status']);

        $volunteers = Volunteer::query()
            ->filter($filters)
            ->orderBy('full_name')
            ->get();

        return view('volunteers.print', compact('volunteers', 'filters'));
    }

    /**
     * Perform bulk status changes, export, or deletion on selected volunteers.
     */
    public function bulk(Request $request): RedirectResponse|StreamedResponse
    {
        $validated = $request->validate([
            'action' => ['required', Rule::in(['activate', 'deactivate', 'pending', 'export', 'delete'])],
            'volunteer_ids' => ['required', 'array', 'min:1'],
            'volunteer_ids.*' => ['integer', 'exists:volunteers,id'],
        ]);

        $ids = $validated['volunteer_ids'];
        $action = $validated['action'];

        if ($action === 'export') {
            return redirect()->route('volunteers.export', ['ids' => implode(',', $ids)]);
        }

        if ($action === 'delete') {
            abort_unless($request->user()?->isSuperAdmin(), 403, 'Only Super Administrators may bulk-delete volunteers.');

            $volunteers = Volunteer::query()->whereIn('id', $ids)->get();
            $count = $volunteers->count();

            foreach ($volunteers as $volunteer) {
                $photoPath = $volunteer->profile_photo;
                $volunteer->delete();
                $this->deletePhoto($photoPath);
            }

            ActivityLogger::log(
                action: 'bulk_action',
                subjectType: 'Volunteer',
                subjectId: null,
                subjectLabel: "Bulk Delete ({$count})",
                description: "Bulk-deleted {$count} volunteer records.",
                properties: ['ids' => $ids],
            );

            return redirect()
                ->route('volunteers.index')
                ->with('success', "{$count} selected volunteers were deleted.");
        }

        $targetStatus = match ($action) {
            'activate' => 'Active',
            'deactivate' => 'Inactive',
            'pending' => 'Pending',
        };

        $volunteers = Volunteer::query()->whereIn('id', $ids)->get();
        $approvedCount = 0;

        foreach ($volunteers as $volunteer) {
            $wasPending = $volunteer->status === 'Pending';
            $volunteer->update(['status' => $targetStatus]);

            if ($targetStatus === 'Active' && $wasPending) {
                $approvedCount++;
                $this->sendApprovalEmailSafely($volunteer);
            }
        }

        ActivityLogger::log(
            action: 'bulk_action',
            subjectType: 'Volunteer',
            subjectId: null,
            subjectLabel: "Bulk Status -> {$targetStatus}",
            description: "Updated status to {$targetStatus} for {$volunteers->count()} volunteers.",
            properties: ['ids' => $ids, 'status' => $targetStatus, 'approved_notified' => $approvedCount],
        );

        return redirect()
            ->route('volunteers.index')
            ->with('success', "Updated {$volunteers->count()} volunteer records to {$targetStatus}.");
    }

    /**
     * Show the form for registering a new volunteer.
     */
    public function create(): View
    {
        return view('volunteers.create', [
            'nextVolunteerCode' => Volunteer::generateVolunteerCode(),
            'genders' => Volunteer::GENDERS,
            'statuses' => Volunteer::STATUSES,
            'availabilities' => Volunteer::AVAILABILITIES,
            'suggestedSkills' => Volunteer::SUGGESTED_SKILLS,
        ]);
    }

    /**
     * Store a newly registered volunteer in the database.
     */
    public function store(VolunteerRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['profile_photo', 'remove_photo']);
        $data['user_id'] = $request->user()?->id;

        $uploadedPath = null;

        try {
            if ($request->hasFile('profile_photo')) {
                $uploadedPath = $request->file('profile_photo')->store('volunteers', 'public');
                $data['profile_photo'] = $uploadedPath;
            }

            $volunteer = Volunteer::query()->create($data);

            ActivityLogger::forModel(
                action: 'created',
                subject: $volunteer,
                label: "{$volunteer->full_name} ({$volunteer->volunteer_code})",
                description: "Registered volunteer {$volunteer->full_name} ({$volunteer->volunteer_code}) with status {$volunteer->status}.",
            );

            return redirect()
                ->route('volunteers.index')
                ->with('success', "Volunteer {$volunteer->full_name} ({$volunteer->volunteer_code}) has been registered.");
        } catch (Throwable $exception) {
            $this->deletePhoto($uploadedPath);
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Unable to register volunteer. Please check the form and try again.');
        }
    }

    /**
     * Display the specified volunteer profile with hours, certifications, shifts, and activity timeline.
     */
    public function show(Volunteer $volunteer): View
    {
        $volunteer->loadMissing([
            'registeredBy',
            'assignments' => fn ($q) => $q->with('event')->latest(),
            'hours' => fn ($q) => $q->with('event')->latest('log_date')->latest('id'),
            'certifications' => fn ($q) => $q->latest('expiry_date'),
        ]);

        $totalHours = (float) $volunteer->hours->sum('hours');
        $events = Event::query()->orderByDesc('event_date')->get(['id', 'event_code', 'title', 'event_date']);
        $timeline = ActivityLog::query()
            ->where('subject_type', 'Volunteer')
            ->where('subject_id', $volunteer->id)
            ->latest('id')
            ->take(10)
            ->get();

        return view('volunteers.show', compact('volunteer', 'totalHours', 'events', 'timeline'));
    }

    /**
     * Render a printable digital volunteer ID badge with QR code.
     */
    public function badge(Volunteer $volunteer): View
    {
        return view('volunteers.badge', compact('volunteer'));
    }

    /**
     * Show the form for editing the specified volunteer.
     */
    public function edit(Volunteer $volunteer): View
    {
        return view('volunteers.edit', [
            'volunteer' => $volunteer,
            'genders' => Volunteer::GENDERS,
            'statuses' => Volunteer::STATUSES,
            'availabilities' => Volunteer::AVAILABILITIES,
            'suggestedSkills' => Volunteer::SUGGESTED_SKILLS,
        ]);
    }

    /**
     * Update the specified volunteer in the database.
     */
    public function update(VolunteerRequest $request, Volunteer $volunteer): RedirectResponse
    {
        $data = $request->safe()->except(['profile_photo', 'remove_photo']);
        $previousPhoto = $volunteer->profile_photo;
        $previousStatus = $volunteer->status;
        $newPhotoPath = null;
        $shouldDeletePrevious = false;

        try {
            if ($request->hasFile('profile_photo')) {
                $newPhotoPath = $request->file('profile_photo')->store('volunteers', 'public');
                $data['profile_photo'] = $newPhotoPath;
                $shouldDeletePrevious = true;
            } elseif ($request->boolean('remove_photo')) {
                $data['profile_photo'] = null;
                $shouldDeletePrevious = true;
            }

            $volunteer->update($data);

            if ($shouldDeletePrevious) {
                $this->deletePhoto($previousPhoto);
            }

            $becameActive = $previousStatus !== 'Active' && $volunteer->status === 'Active';

            if ($becameActive && $previousStatus === 'Pending') {
                $this->sendApprovalEmailSafely($volunteer);
            }

            ActivityLogger::forModel(
                action: $becameActive ? 'approved' : 'updated',
                subject: $volunteer,
                label: "{$volunteer->full_name} ({$volunteer->volunteer_code})",
                description: $becameActive
                    ? "Approved and activated volunteer {$volunteer->full_name} ({$volunteer->volunteer_code})."
                    : "Updated profile details for {$volunteer->full_name} ({$volunteer->volunteer_code}).",
                properties: ['previous_status' => $previousStatus, 'new_status' => $volunteer->status],
            );

            return redirect()
                ->route('volunteers.show', $volunteer)
                ->with('success', "Volunteer {$volunteer->full_name} ({$volunteer->volunteer_code}) was updated successfully.");
        } catch (Throwable $exception) {
            $this->deletePhoto($newPhotoPath);
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Unable to update volunteer details right now. Please try again.');
        }
    }

    /**
     * Remove the specified volunteer and any associated profile photo (Super Admin only).
     */
    public function destroy(Request $request, Volunteer $volunteer): RedirectResponse
    {
        abort_unless($request->user()?->isSuperAdmin(), 403, 'Only Super Administrators may delete volunteer records.');

        $photoPath = $volunteer->profile_photo;
        $name = $volunteer->full_name;
        $code = $volunteer->volunteer_code;
        $id = $volunteer->id;

        try {
            $volunteer->delete();
            $this->deletePhoto($photoPath);

            ActivityLogger::log(
                action: 'deleted',
                subjectType: 'Volunteer',
                subjectId: $id,
                subjectLabel: "{$name} ({$code})",
                description: "Deleted volunteer {$name} ({$code}).",
            );

            return redirect()
                ->route('volunteers.index')
                ->with('success', "Volunteer {$name} ({$code}) has been removed.");
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->with('error', 'Failed to delete the volunteer record. Please try again.');
        }
    }

    private function deletePhoto(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    private function sendApprovalEmailSafely(Volunteer $volunteer): void
    {
        try {
            Mail::to($volunteer->email)->send(new VolunteerApprovedMail($volunteer));
        } catch (Throwable $exception) {
            report($exception);
        }
    }

    private function sanitizeCsvCell(?string $value): string
    {
        $text = (string) $value;
        if ($text !== '' && in_array($text[0], ['=', '@', "\t", "\r"], true)) {
            return "'".$text;
        }

        return $text;
    }
}
