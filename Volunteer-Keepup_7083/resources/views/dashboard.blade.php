@extends('layouts.app')

@section('title', 'Command Dashboard')
@section('page-title', 'Command Dashboard')
@section('page-subtitle', 'Real-time volunteer network metrics, operations telemetry, and compliance alerts')

@section('content')
    @php
        $activeRate = $totalVolunteers > 0 ? round(($activeVolunteers / $totalVolunteers) * 100) : 0;
    @endphp

    <!-- Command Telemetry Ribbon -->
    <div class="vk-command-ribbon p-3 p-lg-4 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="vk-status-dot"></span>
                <span class="vk-mono text-info text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.08em;">
                    Network Operational &bull; {{ $activeRate }}% Active Capacity &bull; {{ number_format($totalHoursLogged, 1) }} Service Hrs Logged
                </span>
            </div>
            <h2 class="h5 fw-bold text-white mb-0">Volunteer Operations Overview</h2>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('events.create') }}" class="btn btn-vk-glass btn-sm px-3">
                <i class="fa-solid fa-calendar-plus me-1 text-info"></i> New Event
            </a>
            <a href="{{ route('volunteers.index') }}" class="btn btn-vk-glass btn-sm px-3">
                <i class="fa-solid fa-table-list me-1 text-info"></i> Directory
            </a>
            <a href="{{ route('volunteers.create') }}" class="btn btn-vk-primary btn-sm px-3">
                <i class="fa-solid fa-user-plus me-1"></i> Register Volunteer
            </a>
        </div>
    </div>

    <!-- Summary KPI Cards -->
    <div class="row g-3 g-lg-4 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="vk-card vk-kpi-card p-3 p-lg-4 h-100">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <div class="text-secondary small fw-semibold text-uppercase vk-mono" style="font-size: 0.72rem;">Total Volunteers</div>
                        <div class="fs-2 vk-kpi-value text-white mt-1" data-countup="{{ $totalVolunteers }}">{{ $totalVolunteers }}</div>
                    </div>
                    <span class="vk-kpi-icon bg-info bg-opacity-10 text-info">
                        <i class="fa-solid fa-users"></i>
                    </span>
                </div>
                <div class="d-flex justify-content-between align-items-center small">
                    <span class="text-secondary">{{ $citiesCovered }} {{ Str::plural('city', $citiesCovered) }} covered</span>
                    <a href="{{ route('volunteers.index') }}" class="text-info text-decoration-none fw-semibold">Explore &rarr;</a>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="vk-card vk-kpi-card p-3 p-lg-4 h-100">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <div class="text-secondary small fw-semibold text-uppercase vk-mono" style="font-size: 0.72rem;">Active / Pending</div>
                        <div class="fs-2 vk-kpi-value text-success mt-1" data-countup="{{ $activeVolunteers }}">{{ $activeVolunteers }}</div>
                    </div>
                    <span class="vk-kpi-icon bg-success bg-opacity-10 text-success">
                        <i class="fa-solid fa-user-check"></i>
                    </span>
                </div>
                <div class="d-flex justify-content-between align-items-center small">
                    <span class="text-secondary">{{ $inactiveVolunteers }} inactive &bull; {{ $pendingVolunteers }} pending</span>
                    <a href="{{ route('volunteers.index', ['status' => 'Pending']) }}" class="text-decoration-none text-success fw-semibold">Queue &rarr;</a>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="vk-card vk-kpi-card p-3 p-lg-4 h-100">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <div class="text-secondary small fw-semibold text-uppercase vk-mono" style="font-size: 0.72rem;">Service Hours</div>
                        <div class="fs-2 vk-kpi-value text-info mt-1" data-countup="{{ number_format($totalHoursLogged, 1, '.', '') }}">{{ number_format($totalHoursLogged, 1) }}</div>
                    </div>
                    <span class="vk-kpi-icon bg-primary bg-opacity-10 text-primary">
                        <i class="fa-solid fa-stopwatch"></i>
                    </span>
                </div>
                <div class="d-flex justify-content-between align-items-center small">
                    <span class="text-secondary">{{ $upcomingEventsCount }} active/upcoming events</span>
                    <a href="{{ route('hours.index') }}" class="text-info text-decoration-none fw-semibold">Log Hours &rarr;</a>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="vk-card vk-kpi-card p-3 p-lg-4 h-100">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <div class="text-secondary small fw-semibold text-uppercase vk-mono" style="font-size: 0.72rem;">Credential Alerts</div>
                        <div class="fs-2 vk-kpi-value text-{{ $expiringCertificationsCount > 0 ? 'warning' : 'success' }} mt-1" data-countup="{{ $expiringCertificationsCount }}">{{ $expiringCertificationsCount }}</div>
                    </div>
                    <span class="vk-kpi-icon bg-warning bg-opacity-10 text-warning">
                        <i class="fa-solid fa-certificate"></i>
                    </span>
                </div>
                <div class="d-flex justify-content-between align-items-center small">
                    <span class="text-secondary">Expiring within 30 days / expired</span>
                    <a href="{{ route('certifications.index', ['compliance' => 'expiring']) }}" class="text-warning text-decoration-none fw-semibold">Inspect &rarr;</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts & Status -->
    <div class="row g-3 g-lg-4 mb-4">
        <div class="col-12 col-lg-8">
            <div class="vk-card p-3 p-lg-4 h-100">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h2 class="h6 fw-bold text-white mb-0">Volunteer Registrations (Last 6 Months)</h2>
                        <div class="text-secondary small">Monthly onboarding velocity based on joining dates ({{ $newThisMonth }} joined this month)</div>
                    </div>
                    <span class="vk-code-badge">6M TELEMETRY</span>
                </div>
                <div class="vk-chart-container">
                    <canvas id="registrationsChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="vk-card p-3 p-lg-4 h-100 d-flex flex-column">
                <div class="mb-3">
                    <h2 class="h6 fw-bold text-white mb-0">Status Distribution</h2>
                    <div class="text-secondary small">Live volunteer readiness breakdown</div>
                </div>
                <div class="vk-chart-container flex-grow-1" style="height: 220px;">
                    <canvas id="statusChart"></canvas>
                </div>
                <div class="row text-center pt-3 mt-2 border-top border-secondary border-opacity-25 g-2 small">
                    <div class="col-4">
                        <div class="fw-bold text-success vk-mono fs-6">{{ $statusBreakdown['Active'] }}</div>
                        <div class="text-secondary">Active</div>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-secondary vk-mono fs-6">{{ $statusBreakdown['Inactive'] }}</div>
                        <div class="text-secondary">Inactive</div>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-warning vk-mono fs-6">{{ $statusBreakdown['Pending'] }}</div>
                        <div class="text-secondary">Pending</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Operations Modules Row: Events, Hours Leaderboard, Compliance Alerts -->
    <div class="row g-3 g-lg-4 mb-4">
        <div class="col-12 col-lg-4">
            <div class="vk-card p-3 p-lg-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 fw-bold text-white mb-0">
                        <i class="fa-solid fa-calendar-days text-info me-2"></i>Upcoming Events
                    </h2>
                    <a href="{{ route('events.index') }}" class="small text-info text-decoration-none">All &rarr;</a>
                </div>
                @forelse($upcomingEvents as $event)
                    @php
                        $fillPct = $event->capacity > 0 ? min(100, round(($event->active_assignments_count / $event->capacity) * 100)) : 0;
                    @endphp
                    <div class="vk-surface-soft rounded-3 p-3 mb-2">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                            <a href="{{ route('events.show', $event) }}" class="fw-semibold text-white text-decoration-none small">
                                {{ $event->title }}
                            </a>
                            <span class="badge text-bg-{{ $event->status_badge_class }}">{{ $event->status }}</span>
                        </div>
                        <div class="text-secondary vk-mono mb-2" style="font-size: 0.72rem;">
                            {{ $event->event_date->format('M d, Y') }} &bull; {{ $event->city }}
                        </div>
                        <div class="d-flex justify-content-between small text-secondary mb-1">
                            <span>Staffing</span>
                            <span class="vk-mono text-info">{{ $event->active_assignments_count }}/{{ $event->capacity }}</span>
                        </div>
                        <div class="progress vk-progress">
                            <div class="progress-bar vk-progress-bar" style="width: {{ $fillPct }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-secondary small mb-0">No upcoming events scheduled.</p>
                @endforelse
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="vk-card p-3 p-lg-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 fw-bold text-white mb-0">
                        <i class="fa-solid fa-trophy text-warning me-2"></i>Top Service Contributors
                    </h2>
                    <a href="{{ route('hours.index') }}" class="small text-info text-decoration-none">Hours &rarr;</a>
                </div>
                @forelse($topHoursVolunteers as $leader)
                    <div class="vk-surface-soft rounded-3 p-2 px-3 mb-2 d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-2">
                            @include('volunteers._avatar', ['volunteer' => $leader, 'size' => 'sm'])
                            <div>
                                <a href="{{ route('volunteers.show', $leader) }}" class="fw-semibold text-white text-decoration-none small">
                                    {{ $leader->full_name }}
                                </a>
                                <div class="text-secondary vk-mono" style="font-size: 0.7rem;">{{ $leader->volunteer_code }}</div>
                            </div>
                        </div>
                        <span class="vk-code-badge">{{ number_format((float) $leader->hours_sum_hours, 1) }} hrs</span>
                    </div>
                @empty
                    <p class="text-secondary small mb-0">No service hours logged yet.</p>
                @endforelse
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="vk-card p-3 p-lg-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 fw-bold text-white mb-0">
                        <i class="fa-solid fa-shield-virus text-warning me-2"></i>Compliance Watch
                    </h2>
                    <a href="{{ route('certifications.index') }}" class="small text-info text-decoration-none">All &rarr;</a>
                </div>
                @forelse($expiringCertifications as $cert)
                    <div class="vk-surface-soft rounded-3 p-2 px-3 mb-2 d-flex justify-content-between align-items-center gap-2">
                        <div class="overflow-hidden">
                            <div class="fw-semibold text-white small text-truncate">{{ $cert->title }}</div>
                            <div class="text-secondary small text-truncate">
                                {{ $cert->volunteer?->full_name }} &bull; {{ $cert->expiry_date?->format('M d, Y') }}
                            </div>
                        </div>
                        <span class="badge text-bg-{{ $cert->compliance_badge_class }}">{{ $cert->compliance_status }}</span>
                    </div>
                @empty
                    <div class="vk-surface-soft rounded-3 p-3 text-center text-secondary small">
                        <i class="fa-solid fa-circle-check text-success fs-4 mb-2 d-block"></i>
                        All volunteer certifications are currently valid.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Cities, Top Skills, & Audit Activity -->
    <div class="row g-3 g-lg-4 mb-4">
        <div class="col-12 col-md-6 col-xl-4">
            <div class="vk-card p-3 p-lg-4 h-100">
                <h2 class="h6 fw-bold text-white mb-3">
                    <i class="fa-solid fa-location-dot text-info me-2"></i>Regional Hubs
                </h2>
                @forelse($topCities as $cityRow)
                    @php
                        $pct = $totalVolunteers > 0 ? round(($cityRow->total / $totalVolunteers) * 100) : 0;
                    @endphp
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <a href="{{ route('volunteers.index', ['city' => $cityRow->city]) }}" class="text-decoration-none fw-medium text-light">
                                {{ $cityRow->city }}
                            </a>
                            <span class="text-secondary vk-mono">{{ $cityRow->total }} ({{ $pct }}%)</span>
                        </div>
                        <div class="progress vk-progress">
                            <div class="progress-bar vk-progress-bar" role="progressbar" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-secondary small mb-0">No city statistics available yet.</p>
                @endforelse
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-4">
            <div class="vk-card p-3 p-lg-4 h-100">
                <h2 class="h6 fw-bold text-white mb-3">
                    <i class="fa-solid fa-microchip text-success me-2"></i>Top Capabilities
                </h2>
                <div class="d-flex flex-wrap gap-2">
                    @forelse($topSkills as $skill => $count)
                        <a href="{{ route('volunteers.index', ['skills' => $skill]) }}"
                           class="vk-skill-pill text-decoration-none">
                            {{ $skill }} <span class="vk-chip-count">{{ $count }}</span>
                        </a>
                    @empty
                        <p class="text-secondary small mb-0">No skills recorded yet.</p>
                    @endforelse
                </div>

                <hr class="my-3 border-secondary border-opacity-25">
                <h3 class="h6 fw-bold mb-2 vk-mono text-uppercase text-secondary" style="font-size: 0.72rem;">Gender Demographics</h3>
                <div class="d-flex flex-wrap gap-3 small">
                    @foreach(\App\Models\Volunteer::GENDERS as $genderOption)
                        <div class="vk-surface-soft px-2 py-1 rounded-2">
                            <span class="fw-semibold text-info vk-mono">{{ $genderBreakdown[$genderOption] ?? 0 }}</span>
                            <span class="text-secondary">{{ $genderOption }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-4">
            <div class="vk-card p-3 p-lg-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 fw-bold text-white mb-0">
                        <i class="fa-solid fa-clock-rotate-left text-info me-2"></i>Recent Audit Activity
                    </h2>
                    <a href="{{ route('activities.index') }}" class="small text-info text-decoration-none">Timeline &rarr;</a>
                </div>
                @forelse($recentActivities as $log)
                    <div class="border-bottom border-secondary border-opacity-25 py-2 small">
                        <div class="d-flex justify-content-between align-items-center gap-2">
                            <span class="badge text-bg-{{ $log->action_badge_class }} vk-mono" style="font-size: 0.65rem;">{{ strtoupper($log->action) }}</span>
                            <span class="text-secondary vk-mono" style="font-size: 0.68rem;">{{ $log->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="text-light mt-1">{{ $log->description }}</div>
                        <div class="text-secondary" style="font-size: 0.72rem;">by {{ $log->actor_name }}</div>
                    </div>
                @empty
                    <p class="text-secondary small mb-0">No activity recorded yet.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Recently Registered Volunteers -->
    <div class="vk-card overflow-hidden">
        <div class="p-3 p-lg-4 border-bottom border-secondary border-opacity-25 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h2 class="h6 fw-bold text-white mb-0">Recently Registered Volunteers</h2>
                <div class="text-secondary small">Latest volunteer profiles synchronized to the registry</div>
            </div>
            <a href="{{ route('volunteers.index') }}" class="btn btn-sm btn-vk-glass">
                Manage All Volunteers
            </a>
        </div>

        <div class="table-responsive">
            <table class="table vk-table align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Volunteer</th>
                        <th>Code</th>
                        <th>Contact</th>
                        <th>City</th>
                        <th>Skills</th>
                        <th>Joining Date</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentVolunteers as $volunteer)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-3">
                                    @include('volunteers._avatar', ['volunteer' => $volunteer, 'size' => 'sm'])
                                    <div>
                                        <a href="{{ route('volunteers.show', $volunteer) }}" class="fw-semibold text-white text-decoration-none">
                                            {{ $volunteer->full_name }}
                                        </a>
                                        <div class="text-secondary small">{{ $volunteer->availability }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="vk-code-badge">{{ $volunteer->volunteer_code }}</span>
                            </td>
                            <td>
                                <div class="small text-light">{{ $volunteer->email }}</div>
                                <div class="text-secondary small vk-mono">{{ $volunteer->phone }}</div>
                            </td>
                            <td class="small">{{ $volunteer->city }}, {{ $volunteer->state }}</td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach(array_slice($volunteer->skills_list, 0, 2) as $skill)
                                        <span class="vk-skill-pill">{{ $skill }}</span>
                                    @endforeach
                                    @if(count($volunteer->skills_list) > 2)
                                        <span class="vk-chip-count">+{{ count($volunteer->skills_list) - 2 }}</span>
                                    @endif
                                </div>
                            </td>
                            <td class="small text-secondary vk-mono">{{ $volunteer->joining_date->format('M d, Y') }}</td>
                            <td>
                                <span class="badge rounded-pill text-bg-{{ $volunteer->status_badge_class }}">
                                    {{ $volunteer->status }}
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('volunteers.show', $volunteer) }}" class="btn btn-vk-glass" title="View Profile">
                                        <i class="fa-solid fa-eye text-info"></i>
                                    </a>
                                    <a href="{{ route('volunteers.badge', $volunteer) }}" class="btn btn-vk-glass" title="Digital ID Badge">
                                        <i class="fa-solid fa-qrcode text-success"></i>
                                    </a>
                                    <a href="{{ route('volunteers.edit', $volunteer) }}" class="btn btn-vk-glass" title="Edit Volunteer">
                                        <i class="fa-solid fa-pen-to-square text-light"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-secondary">
                                <i class="fa-solid fa-users-slash fs-3 mb-2 d-block"></i>
                                No volunteers registered yet. <a href="{{ route('volunteers.create') }}" class="text-info">Add the first volunteer</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const tooltipOptions = {
                backgroundColor: 'rgba(11, 17, 36, 0.95)',
                borderColor: 'rgba(34, 211, 238, 0.45)',
                borderWidth: 1,
                titleColor: '#f8fafc',
                bodyColor: '#cbd5e1',
                padding: 10,
                cornerRadius: 8
            };

            const monthlyCtx = document.getElementById('registrationsChart');
            if (monthlyCtx) {
                const ctx2d = monthlyCtx.getContext('2d');
                const barGradient = ctx2d.createLinearGradient(0, 0, 0, 260);
                barGradient.addColorStop(0, 'rgba(34, 211, 238, 0.95)');
                barGradient.addColorStop(1, 'rgba(16, 185, 129, 0.35)');

                new Chart(monthlyCtx, {
                    type: 'bar',
                    data: {
                        labels: @json($monthlyLabels),
                        datasets: [{
                            label: 'New Volunteers',
                            data: @json($monthlySeries),
                            backgroundColor: barGradient,
                            borderColor: '#22d3ee',
                            borderWidth: 1,
                            borderRadius: 8,
                            maxBarThickness: 42
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: tooltipOptions
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: { precision: 0, color: '#94a3b8' },
                                grid: { color: 'rgba(148, 163, 184, 0.12)' }
                            },
                            x: {
                                ticks: { color: '#94a3b8' },
                                grid: { display: false }
                            }
                        }
                    }
                });
            }

            const statusCtx = document.getElementById('statusChart');
            if (statusCtx) {
                new Chart(statusCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Active', 'Inactive', 'Pending'],
                        datasets: [{
                            data: [
                                {{ $statusBreakdown['Active'] }},
                                {{ $statusBreakdown['Inactive'] }},
                                {{ $statusBreakdown['Pending'] }}
                            ],
                            backgroundColor: ['#10b981', '#64748b', '#f59e0b'],
                            borderWidth: 2,
                            borderColor: '#090e1e',
                            hoverOffset: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '70%',
                        plugins: {
                            tooltip: tooltipOptions,
                            legend: {
                                position: 'bottom',
                                labels: {
                                    color: '#cbd5e1',
                                    boxWidth: 12,
                                    padding: 14
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
@endpush
