@extends('layouts.app')

@section('title', $event->title)
@section('page-title', 'Event Shift Roster')
@section('page-subtitle', $event->event_code . ' • ' . $event->event_date->format('M d, Y'))

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <a href="{{ route('events.index') }}" class="btn btn-vk-glass btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Events
        </a>
        <div class="d-flex gap-2">
            <a href="{{ route('events.edit', $event) }}" class="btn btn-vk-primary btn-sm px-3">
                <i class="fa-solid fa-pen-to-square me-1"></i> Edit Event
            </a>
            @if(auth()->user()?->isSuperAdmin())
                <button type="button"
                        class="btn btn-outline-danger btn-sm px-3"
                        data-bs-toggle="modal"
                        data-bs-target="#deleteVolunteerModal"
                        data-delete-url="{{ route('events.destroy', $event) }}"
                        data-volunteer-name="{{ $event->title }}"
                        data-volunteer-code="{{ $event->event_code }}">
                    <i class="fa-solid fa-trash-can me-1"></i> Delete
                </button>
            @endif
        </div>
    </div>

    <!-- Event Overview Banner -->
    <div class="vk-command-ribbon p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="vk-code-badge">{{ $event->event_code }}</span>
                    <span class="badge text-bg-{{ $event->status_badge_class }}">{{ $event->status }}</span>
                    <span class="badge text-bg-dark border border-secondary">{{ $event->category }}</span>
                </div>
                <h2 class="h4 fw-bold text-white mb-2">{{ $event->title }}</h2>
                <div class="d-flex flex-wrap gap-3 text-secondary small mb-2">
                    <span><i class="fa-regular fa-calendar text-info me-1"></i>{{ $event->event_date->format('l, M d, Y') }}</span>
                    <span class="vk-mono"><i class="fa-regular fa-clock text-success me-1"></i>{{ substr($event->start_time, 0, 5) }} &ndash; {{ substr($event->end_time, 0, 5) }}</span>
                    <span><i class="fa-solid fa-location-dot text-warning me-1"></i>{{ $event->location }}, {{ $event->city }}</span>
                </div>
                @if($event->description)
                    <p class="text-light small mb-2">{{ $event->description }}</p>
                @endif
                <div class="d-flex flex-wrap gap-1">
                    @foreach($event->required_skills_list as $skill)
                        <span class="vk-skill-pill">{{ $skill }}</span>
                    @endforeach
                </div>
            </div>
            <div class="vk-surface-soft rounded-3 p-3 text-end">
                <div class="text-secondary vk-mono" style="font-size: 0.7rem;">STAFFING</div>
                <div class="fs-3 fw-bold text-info vk-mono">{{ $activeCount }}/{{ $event->capacity }}</div>
                <div class="small text-secondary vk-mono">{{ number_format($totalEventHours, 1) }} hrs logged</div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <!-- Smart Skill-Matched Volunteer Recommendations -->
        <div class="col-12 col-lg-5">
            <div class="vk-card p-4 h-100">
                <h3 class="h6 fw-bold text-white mb-1">
                    <i class="fa-solid fa-wand-magic-sparkles text-info me-2"></i>Smart Volunteer Matches
                </h3>
                <p class="text-secondary small mb-3">Active volunteers ranked by required skills, city proximity, and shift availability</p>

                @forelse($suggestedMatches as $match)
                    @php $cand = $match['volunteer']; @endphp
                    <div class="vk-surface-soft rounded-3 p-3 mb-2">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <div class="d-flex align-items-center gap-2">
                                @include('volunteers._avatar', ['volunteer' => $cand, 'size' => 'sm'])
                                <div>
                                    <a href="{{ route('volunteers.show', $cand) }}" class="fw-semibold text-white text-decoration-none small">
                                        {{ $cand->full_name }}
                                    </a>
                                    <div class="text-secondary vk-mono" style="font-size: 0.7rem;">
                                        {{ $cand->city }} &bull; {{ $cand->availability }}
                                    </div>
                                </div>
                            </div>
                            @if($match['has_conflict'])
                                <span class="badge text-bg-danger">Conflict</span>
                            @elseif($match['same_city'])
                                <span class="badge text-bg-info text-dark">Local</span>
                            @endif
                        </div>

                        @if(count($match['matched_skills']) > 0)
                            <div class="d-flex flex-wrap gap-1 mb-2">
                                @foreach($match['matched_skills'] as $skill)
                                    <span class="vk-skill-pill">{{ $skill }}</span>
                                @endforeach
                            </div>
                        @endif

                        @if(!$match['has_conflict'])
                            <form action="{{ route('events.assign', $event) }}" method="POST" class="d-flex gap-2">
                                @csrf
                                <input type="hidden" name="volunteer_id" value="{{ $cand->id }}">
                                <select name="role" class="form-select form-select-sm">
                                    @foreach($assignmentRoles as $roleOption)
                                        <option value="{{ $roleOption }}">{{ $roleOption }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn btn-vk-primary btn-sm px-3">Assign</button>
                            </form>
                        @endif
                    </div>
                @empty
                    <p class="text-secondary small mb-0">No additional active volunteers available to suggest.</p>
                @endforelse
            </div>
        </div>

        <!-- Assigned Roster & Manual Assignment -->
        <div class="col-12 col-lg-7">
            <div class="vk-card p-4 h-100">
                <h3 class="h6 fw-bold text-white mb-3">
                    <i class="fa-solid fa-users-gear text-success me-2"></i>Assigned Shift Roster
                </h3>

                <form action="{{ route('events.assign', $event) }}" method="POST" class="row g-2 mb-4 vk-surface-soft p-3 rounded-3">
                    @csrf
                    <div class="col-12 col-md-5">
                        <select name="volunteer_id" class="form-select form-select-sm" required>
                            <option value="">Select active volunteer...</option>
                            @foreach($availableVolunteers as $cand)
                                <option value="{{ $cand->id }}">{{ $cand->full_name }} ({{ $cand->city }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-md-4">
                        <select name="role" class="form-select form-select-sm" required>
                            @foreach($assignmentRoles as $roleOption)
                                <option value="{{ $roleOption }}">{{ $roleOption }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-md-3 d-grid">
                        <button type="submit" class="btn btn-vk-primary btn-sm">Assign Shift</button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table vk-table table-sm align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Volunteer</th>
                                <th>Role &amp; Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($event->assignments as $assignment)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            @include('volunteers._avatar', ['volunteer' => $assignment->volunteer, 'size' => 'sm'])
                                            <div>
                                                <a href="{{ route('volunteers.show', $assignment->volunteer) }}" class="fw-semibold text-white text-decoration-none small">
                                                    {{ $assignment->volunteer->full_name }}
                                                </a>
                                                <div class="text-secondary vk-mono" style="font-size: 0.7rem;">{{ $assignment->volunteer->volunteer_code }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <form action="{{ route('events.assignments.update', [$event, $assignment]) }}" method="POST" class="d-flex flex-wrap gap-1 align-items-center">
                                            @csrf
                                            @method('PATCH')
                                            <select name="role" class="form-select form-select-sm" style="width: auto;">
                                                @foreach($assignmentRoles as $roleOption)
                                                    <option value="{{ $roleOption }}" @selected($assignment->role === $roleOption)>{{ $roleOption }}</option>
                                                @endforeach
                                            </select>
                                            <select name="status" class="form-select form-select-sm" style="width: auto;">
                                                @foreach($assignmentStatuses as $statusOption)
                                                    <option value="{{ $statusOption }}" @selected($assignment->status === $statusOption)>{{ $statusOption }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="btn btn-vk-glass btn-sm" title="Save">
                                                <i class="fa-solid fa-check text-success"></i>
                                            </button>
                                        </form>
                                    </td>
                                    <td class="text-end">
                                        <form action="{{ route('events.assignments.destroy', [$event, $assignment]) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-vk-glass btn-sm" title="Unassign">
                                                <i class="fa-solid fa-user-minus text-danger"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-secondary small">No volunteers assigned to this event yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
