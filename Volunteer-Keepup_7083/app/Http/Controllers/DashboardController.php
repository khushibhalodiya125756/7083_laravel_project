<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Event;
use App\Models\Volunteer;
use App\Models\VolunteerCertification;
use App\Models\VolunteerHour;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the volunteer management admin dashboard with metrics, alerts, and charts.
     */
    public function index(): View
    {
        $totalVolunteers = Volunteer::query()->count();
        $activeVolunteers = Volunteer::query()->where('status', 'Active')->count();
        $inactiveVolunteers = Volunteer::query()->where('status', 'Inactive')->count();
        $pendingVolunteers = Volunteer::query()->where('status', 'Pending')->count();

        $newThisMonth = Volunteer::query()
            ->whereBetween('joining_date', [
                now()->startOfMonth()->toDateString(),
                now()->endOfMonth()->toDateString(),
            ])
            ->count();

        $citiesCovered = Volunteer::query()
            ->whereNotNull('city')
            ->where('city', '!=', '')
            ->distinct('city')
            ->count('city');

        $recentVolunteers = Volunteer::query()
            ->latest('created_at')
            ->latest('id')
            ->take(6)
            ->get();

        // Build 6-month registration chart series in PHP for cross-DB portability (MySQL & SQLite).
        $monthBuckets = collect(range(5, 0))
            ->map(fn (int $offset): Carbon => now()->startOfMonth()->subMonths($offset));

        $windowStart = $monthBuckets->first()->toDateString();

        $recentJoiningDates = Volunteer::query()
            ->whereDate('joining_date', '>=', $windowStart)
            ->pluck('joining_date');

        $monthlyCounts = $recentJoiningDates
            ->map(fn ($date): string => Carbon::parse($date)->format('Y-m'))
            ->countBy();

        $monthlyLabels = $monthBuckets
            ->map(fn (Carbon $month): string => $month->format('M Y'))
            ->values();

        $monthlySeries = $monthBuckets
            ->map(fn (Carbon $month): int => (int) ($monthlyCounts->get($month->format('Y-m'), 0)))
            ->values();

        $statusBreakdown = [
            'Active' => $activeVolunteers,
            'Inactive' => $inactiveVolunteers,
            'Pending' => $pendingVolunteers,
        ];

        $genderBreakdown = Volunteer::query()
            ->selectRaw('gender, COUNT(*) as total')
            ->groupBy('gender')
            ->pluck('total', 'gender');

        $topCities = Volunteer::query()
            ->selectRaw('city, COUNT(*) as total')
            ->groupBy('city')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $topSkills = Volunteer::query()
            ->pluck('skills')
            ->flatMap(fn (?string $skills): array => array_filter(
                array_map('trim', explode(',', (string) $skills))
            ))
            ->countBy()
            ->sortDesc()
            ->take(6);

        $totalHoursLogged = (float) VolunteerHour::query()->sum('hours');

        $upcomingEventsCount = Event::query()
            ->whereIn('status', ['Upcoming', 'Ongoing'])
            ->count();

        $upcomingEvents = Event::query()
            ->whereIn('status', ['Upcoming', 'Ongoing'])
            ->withCount(['assignments as active_assignments_count' => fn ($q) => $q->where('status', '!=', 'Cancelled')])
            ->orderBy('event_date')
            ->limit(4)
            ->get();

        $expiringCertificationsCount = VolunteerCertification::query()
            ->expiringSoon(30)
            ->count();

        $expiringCertifications = VolunteerCertification::query()
            ->with('volunteer')
            ->expiringSoon(30)
            ->orderBy('expiry_date')
            ->limit(4)
            ->get();

        $topHoursVolunteers = Volunteer::query()
            ->withSum('hours', 'hours')
            ->get()
            ->filter(fn (Volunteer $v): bool => (float) ($v->hours_sum_hours ?? 0) > 0)
            ->sortByDesc('hours_sum_hours')
            ->take(4)
            ->values();

        $recentActivities = ActivityLog::query()
            ->latest('id')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalVolunteers',
            'activeVolunteers',
            'inactiveVolunteers',
            'pendingVolunteers',
            'newThisMonth',
            'citiesCovered',
            'recentVolunteers',
            'monthlyLabels',
            'monthlySeries',
            'statusBreakdown',
            'genderBreakdown',
            'topCities',
            'topSkills',
            'totalHoursLogged',
            'upcomingEventsCount',
            'upcomingEvents',
            'expiringCertificationsCount',
            'expiringCertifications',
            'topHoursVolunteers',
            'recentActivities',
        ));
    }
}
