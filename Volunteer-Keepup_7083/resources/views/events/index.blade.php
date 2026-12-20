@extends('layouts.app')

@section('title', 'Events & Shift Scheduling')
@section('page-title', 'Events & Shift Scheduling')
@section('page-subtitle', 'Coordinate community drives, skill-matched rosters, and staffing capacity')

@section('content')
    <div class="vk-card p-3 p-lg-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h2 class="h6 fw-bold text-white mb-0"><i class="fa-solid fa-filter text-info me-2"></i>Filter Events</h2>
                <div class="text-secondary small">Search by title, code, venue, city, or required skill</div>
            </div>
            <a href="{{ route('events.create') }}" class="btn btn-vk-primary btn-sm">
                <i class="fa-solid fa-calendar-plus me-1"></i> Create Event
            </a>
        </div>

        <form action="{{ route('events.index') }}" method="GET" class="row g-2 g-md-3 align-items-end">
            <div class="col-12 col-md-4">
                <label class="form-label small text-secondary mb-1">Search</label>
                <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control form-control-sm" placeholder="Title, code, skill, or location...">
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label small text-secondary mb-1">Category</label>
                <select name="category" class="form-select form-select-sm">
                    <option value="">All Categories</option>
                    @foreach($categories as $categoryOption)
                        <option value="{{ $categoryOption }}" @selected(($filters['category'] ?? '') === $categoryOption)>{{ $categoryOption }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small text-secondary mb-1">City</label>
                <select name="city" class="form-select form-select-sm">
                    <option value="">All Cities</option>
                    @foreach($cities as $cityOption)
                        <option value="{{ $cityOption }}" @selected(($filters['city'] ?? '') === $cityOption)>{{ $cityOption }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small text-secondary mb-1">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    @foreach($statuses as $statusOption)
                        <option value="{{ $statusOption }}" @selected(($filters['status'] ?? '') === $statusOption)>{{ $statusOption }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-1 d-grid">
                <button type="submit" class="btn btn-info text-dark btn-sm fw-bold">Go</button>
            </div>
        </form>
    </div>

    <div class="row g-3 g-lg-4">
        @forelse($events as $event)
            @php
                $fillPct = $event->capacity > 0 ? min(100, round(($event->active_assignments_count / $event->capacity) * 100)) : 0;
            @endphp
            <div class="col-12 col-md-6 col-xl-4">
                <div class="vk-card vk-kpi-card p-4 h-100 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <span class="vk-code-badge">{{ $event->event_code }}</span>
                        <span class="badge rounded-pill text-bg-{{ $event->status_badge_class }}">{{ $event->status }}</span>
                    </div>

                    <h3 class="h5 fw-bold text-white mb-1">
                        <a href="{{ route('events.show', $event) }}" class="text-white text-decoration-none">{{ $event->title }}</a>
                    </h3>
                    <div class="small text-info mb-2">{{ $event->category }}</div>

                    <div class="small text-secondary mb-3">
                        <div><i class="fa-regular fa-calendar me-2 text-info"></i>{{ $event->event_date->format('D, M d, Y') }}</div>
                        <div class="vk-mono"><i class="fa-regular fa-clock me-2 text-success"></i>{{ substr($event->start_time, 0, 5) }} &ndash; {{ substr($event->end_time, 0, 5) }}</div>
                        <div><i class="fa-solid fa-location-dot me-2 text-warning"></i>{{ $event->location }}, {{ $event->city }}</div>
                    </div>

                    <div class="d-flex flex-wrap gap-1 mb-3">
                        @foreach($event->required_skills_list as $skill)
                            <span class="vk-skill-pill">{{ $skill }}</span>
                        @endforeach
                    </div>

                    <div class="mt-auto pt-3 border-top border-secondary border-opacity-25">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-secondary">Shift Staffing</span>
                            <span class="vk-mono text-info">{{ $event->active_assignments_count }} / {{ $event->capacity }}</span>
                        </div>
                        <div class="progress vk-progress mb-3">
                            <div class="progress-bar vk-progress-bar" style="width: {{ $fillPct }}%"></div>
                        </div>
                        <div class="d-flex justify-content-between gap-2">
                            <a href="{{ route('events.show', $event) }}" class="btn btn-vk-primary btn-sm flex-grow-1">
                                Manage Roster
                            </a>
                            <a href="{{ route('events.edit', $event) }}" class="btn btn-vk-glass btn-sm" title="Edit Event">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="vk-card p-5 text-center">
                    <i class="fa-solid fa-calendar-xmark fs-2 text-secondary mb-2"></i>
                    <h3 class="h6 fw-bold text-white">No events found</h3>
                    <p class="text-secondary small mb-3">Create a volunteer event to start assigning shifts.</p>
                    <a href="{{ route('events.create') }}" class="btn btn-vk-primary btn-sm">Create Event</a>
                </div>
            </div>
        @endforelse
    </div>

    @if($events->hasPages())
        <div class="mt-4 d-flex justify-content-end">
            {{ $events->links() }}
        </div>
    @endif
@endsection
