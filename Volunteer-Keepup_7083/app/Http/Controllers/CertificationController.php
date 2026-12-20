<?php

namespace App\Http\Controllers;

use App\Models\Volunteer;
use App\Models\VolunteerCertification;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class CertificationController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = $request->input('compliance', 'all');

        $query = VolunteerCertification::query()
            ->with(['volunteer', 'uploadedBy'])
            ->orderByRaw('CASE WHEN expiry_date IS NULL THEN 1 ELSE 0 END, expiry_date ASC');

        if ($statusFilter === 'expired') {
            $query->whereNotNull('expiry_date')->whereDate('expiry_date', '<', today()->toDateString());
        } elseif ($statusFilter === 'expiring') {
            $query->whereNotNull('expiry_date')
                ->whereDate('expiry_date', '>=', today()->toDateString())
                ->whereDate('expiry_date', '<=', today()->addDays(30)->toDateString());
        } elseif ($statusFilter === 'valid') {
            $query->where(function ($sub): void {
                $sub->whereNull('expiry_date')
                    ->orWhereDate('expiry_date', '>', today()->addDays(30)->toDateString());
            });
        }

        $certifications = $query->paginate(12)->withQueryString();

        $counts = [
            'total' => VolunteerCertification::query()->count(),
            'expired' => VolunteerCertification::query()->whereNotNull('expiry_date')->whereDate('expiry_date', '<', today()->toDateString())->count(),
            'expiring' => VolunteerCertification::query()->whereNotNull('expiry_date')->whereDate('expiry_date', '>=', today()->toDateString())->whereDate('expiry_date', '<=', today()->addDays(30)->toDateString())->count(),
        ];

        $volunteers = Volunteer::query()->orderBy('full_name')->get(['id', 'volunteer_code', 'full_name']);

        return view('certifications.index', compact('certifications', 'statusFilter', 'counts', 'volunteers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'volunteer_id' => ['required', 'integer', 'exists:volunteers,id'],
            'title' => ['required', 'string', 'min:2', 'max:150'],
            'issuer' => ['nullable', 'string', 'max:150'],
            'credential_number' => ['nullable', 'string', 'max:80'],
            'issued_date' => ['nullable', 'date'],
            'expiry_date' => ['nullable', 'date', 'after_or_equal:issued_date'],
            'document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:4096'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $documentPath = null;

        try {
            if ($request->hasFile('document')) {
                $documentPath = $request->file('document')->store('certifications', 'public');
            }

            $certification = VolunteerCertification::query()->create([
                'volunteer_id' => $validated['volunteer_id'],
                'user_id' => $request->user()?->id,
                'title' => trim($validated['title']),
                'issuer' => isset($validated['issuer']) ? trim((string) $validated['issuer']) : null,
                'credential_number' => isset($validated['credential_number']) ? trim((string) $validated['credential_number']) : null,
                'issued_date' => $validated['issued_date'] ?? null,
                'expiry_date' => $validated['expiry_date'] ?? null,
                'document_path' => $documentPath,
                'notes' => isset($validated['notes']) ? trim((string) $validated['notes']) : null,
            ]);

            $volunteer = Volunteer::query()->find($certification->volunteer_id);

            ActivityLogger::forModel(
                action: 'uploaded',
                subject: $volunteer ?? $certification,
                label: $volunteer ? "{$volunteer->full_name} ({$volunteer->volunteer_code})" : $certification->title,
                description: "Added certification '{$certification->title}' for ".($volunteer?->full_name ?? 'volunteer').'.',
            );

            return back()->with('success', "Certification '{$certification->title}' saved.");
        } catch (Throwable $exception) {
            if ($documentPath && Storage::disk('public')->exists($documentPath)) {
                Storage::disk('public')->delete($documentPath);
            }
            report($exception);

            return back()->withInput()->with('error', 'Unable to save certification. Please try again.');
        }
    }

    public function destroy(VolunteerCertification $certification): RedirectResponse
    {
        $path = $certification->document_path;
        $title = $certification->title;
        $volunteer = $certification->volunteer;

        $certification->delete();

        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }

        if ($volunteer) {
            ActivityLogger::forModel(
                action: 'removed',
                subject: $volunteer,
                label: "{$volunteer->full_name} ({$volunteer->volunteer_code})",
                description: "Removed certification '{$title}' from {$volunteer->full_name}.",
            );
        }

        return back()->with('success', "Certification '{$title}' deleted.");
    }
}
