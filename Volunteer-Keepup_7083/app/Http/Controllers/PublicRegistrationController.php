<?php

namespace App\Http\Controllers;

use App\Http\Requests\PublicVolunteerRequest;
use App\Mail\ApplicationReceivedMail;
use App\Models\Volunteer;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class PublicRegistrationController extends Controller
{
    /**
     * Display the public volunteer self-application form.
     */
    public function create(): View
    {
        return view('public.apply', [
            'genders' => Volunteer::GENDERS,
            'availabilities' => Volunteer::AVAILABILITIES,
            'suggestedSkills' => Volunteer::SUGGESTED_SKILLS,
        ]);
    }

    /**
     * Store a public volunteer submission as Pending review.
     */
    public function store(PublicVolunteerRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['profile_photo']);
        $data['status'] = 'Pending';
        $data['joining_date'] = now()->format('Y-m-d');
        $data['user_id'] = null;

        $uploadedPath = null;

        try {
            if ($request->hasFile('profile_photo')) {
                $uploadedPath = $request->file('profile_photo')->store('volunteers', 'public');
                $data['profile_photo'] = $uploadedPath;
            }

            $volunteer = Volunteer::query()->create($data);

            ActivityLogger::forModel(
                action: 'applied',
                subject: $volunteer,
                label: "{$volunteer->full_name} ({$volunteer->volunteer_code})",
                description: "Public application submitted by {$volunteer->full_name} ({$volunteer->volunteer_code}).",
                actorName: $volunteer->full_name,
            );

            try {
                Mail::to($volunteer->email)->send(new ApplicationReceivedMail($volunteer));
            } catch (Throwable $mailException) {
                report($mailException);
            }

            return redirect()
                ->route('apply.success')
                ->with([
                    'applied_volunteer_code' => $volunteer->volunteer_code,
                    'applied_volunteer_name' => $volunteer->full_name,
                ]);
        } catch (Throwable $exception) {
            if ($uploadedPath && Storage::disk('public')->exists($uploadedPath)) {
                Storage::disk('public')->delete($uploadedPath);
            }
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Unable to submit your application right now. Please try again.');
        }
    }

    /**
     * Display the confirmation receipt after a public volunteer application.
     */
    public function success(): View|RedirectResponse
    {
        if (! session('applied_volunteer_code')) {
            return redirect()->route('apply.create');
        }

        return view('public.apply_success');
    }
}
