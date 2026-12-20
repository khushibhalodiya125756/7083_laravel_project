@extends('layouts.app')

@section('title', 'Volunteers Directory')
@section('page-title', 'Volunteers Directory')
@section('page-subtitle', 'Live search, multi-filter matrix, bulk actions, and CSV/print exports')

@section('content')
    @php
        $activeQuery = array_filter($filters, fn ($v) => filled($v));
        $hasActiveFilters = count($activeQuery) > 0;
    @endphp

    <!-- Search & Filter Panel -->
    <div class="vk-card p-3 p-lg-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h2 class="h6 fw-bold text-white mb-0">
                    <i class="fa-solid fa-filter text-info me-2"></i>Search &amp; Filter Matrix
                </h2>
                <div class="text-secondary small">Instant live filtering by name, email, mobile, code, city, gender, skills, or status</div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a id="exportCsvBtn" href="{{ route('volunteers.export', $activeQuery) }}" class="btn btn-vk-glass btn-sm">
                    <i class="fa-solid fa-file-csv me-1 text-success"></i> Export CSV
                </a>
                <a id="printRosterBtn" href="{{ route('volunteers.print', $activeQuery) }}" target="_blank" rel="noopener" class="btn btn-vk-glass btn-sm">
                    <i class="fa-solid fa-print me-1 text-info"></i> Print Roster
                </a>
                <a href="{{ route('volunteers.create') }}" class="btn btn-vk-primary btn-sm">
                    <i class="fa-solid fa-user-plus me-1"></i> Register Volunteer
                </a>
            </div>
        </div>

        <form id="volunteerFilterForm" action="{{ route('volunteers.index') }}" method="GET" class="row g-2 g-md-3 align-items-end">
            <div class="col-12 col-md-6 col-xl-4">
                <label for="search" class="form-label small fw-semibold text-secondary mb-1">Live Search</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text text-info">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </span>
                    <input type="text"
                           id="search"
                           name="search"
                           value="{{ $filters['search'] ?? '' }}"
                           class="form-control"
                           placeholder="Type name, email, mobile, or code...">
                </div>
            </div>

            <div class="col-6 col-md-3 col-xl-2">
                <label for="city" class="form-label small fw-semibold text-secondary mb-1">City</label>
                <select name="city" id="city" class="form-select form-select-sm">
                    <option value="">All Cities</option>
                    @foreach($cities as $cityOption)
                        <option value="{{ $cityOption }}" @selected(($filters['city'] ?? '') === $cityOption)>
                            {{ $cityOption }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-md-3 col-xl-2">
                <label for="gender" class="form-label small fw-semibold text-secondary mb-1">Gender</label>
                <select name="gender" id="gender" class="form-select form-select-sm">
                    <option value="">All Genders</option>
                    @foreach($genders as $genderOption)
                        <option value="{{ $genderOption }}" @selected(($filters['gender'] ?? '') === $genderOption)>
                            {{ $genderOption }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-md-4 col-xl-2">
                <label for="skillsFilter" class="form-label small fw-semibold text-secondary mb-1">Skills</label>
                <select name="skills" id="skillsFilter" class="form-select form-select-sm">
                    <option value="">All Skills</option>
                    @foreach($skillsOptions as $skillOption)
                        <option value="{{ $skillOption }}" @selected(($filters['skills'] ?? '') === $skillOption)>
                            {{ $skillOption }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-md-4 col-xl-2">
                <label for="status" class="form-label small fw-semibold text-secondary mb-1">Status</label>
                <select name="status" id="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    @foreach($statuses as $statusOption)
                        <option value="{{ $statusOption }}" @selected(($filters['status'] ?? '') === $statusOption)>
                            {{ $statusOption }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 d-flex flex-wrap justify-content-between align-items-center gap-2 pt-2">
                <div class="d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-info text-dark btn-sm px-3 fw-bold">
                        <i class="fa-solid fa-sliders me-1"></i> Apply Filters
                    </button>
                    <a href="{{ route('volunteers.index') }}" class="btn btn-vk-glass btn-sm px-3">
                        <i class="fa-solid fa-rotate-left me-1"></i> Reset Filters
                    </a>
                </div>
                <div class="text-secondary small vk-mono">
                    MATCHES: <strong id="volunteerMatchCount" class="text-info">{{ $volunteers->total() }}</strong>
                </div>
            </div>
        </form>
    </div>

    <!-- Bulk Action Bar -->
    <div id="bulkActionBar" class="vk-bulk-bar p-3 mb-3 d-none">
        <form id="bulkActionForm" action="{{ route('volunteers.bulk') }}" method="POST" class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            @csrf
            <div id="bulkIdsInputs"></div>
            <div class="small text-white">
                <span id="selectedCountBadge" class="badge text-bg-info vk-mono me-1">0</span>
                volunteers selected
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <select id="bulkActionSelect" name="action" class="form-select form-select-sm" style="width: auto;" required>
                    <option value="">Choose bulk action...</option>
                    <option value="activate">Approve &amp; Activate</option>
                    <option value="deactivate">Set Inactive</option>
                    <option value="pending">Move to Pending</option>
                    <option value="export">Export Selected CSV</option>
                    @if(auth()->user()?->isSuperAdmin())
                        <option value="delete">Delete Selected</option>
                    @endif
                </select>
                <button type="submit" class="btn btn-vk-primary btn-sm px-3">Run Action</button>
            </div>
        </form>
    </div>

    <!-- Volunteers Table (AJAX updatable) -->
    <div id="volunteerTableContainer">
        @include('volunteers._table', ['volunteers' => $volunteers, 'filters' => $filters])
    </div>
@endsection
