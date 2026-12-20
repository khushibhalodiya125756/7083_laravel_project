@extends('layouts.app')

@section('title', 'Printable Volunteer Roster')
@section('page-title', 'Printable Volunteer Roster')
@section('page-subtitle', count($volunteers) . ' records ready for export or print')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3 no-print">
        <a href="{{ route('volunteers.index', array_filter($filters, fn ($v) => filled($v))) }}" class="btn btn-vk-glass btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Directory
        </a>
        <button type="button" onclick="window.print()" class="btn btn-vk-primary btn-sm px-4">
            <i class="fa-solid fa-print me-2"></i>Print Roster
        </button>
    </div>

    <div class="vk-card p-4">
        <div class="d-flex justify-content-between align-items-end border-bottom border-secondary border-opacity-25 pb-3 mb-3">
            <div>
                <h2 class="h5 fw-bold mb-1">Volunteer Keepup &mdash; Roster Report</h2>
                <div class="text-secondary small vk-mono">Generated {{ now()->format('M d, Y H:i') }} &bull; Total: {{ $volunteers->count() }}</div>
            </div>
            @if(collect($filters)->filter()->isNotEmpty())
                <div class="small text-secondary vk-mono">
                    Filters: {{ collect($filters)->filter()->map(fn ($v, $k) => "$k=$v")->implode(' | ') }}
                </div>
            @endif
        </div>

        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Mobile</th>
                        <th>City</th>
                        <th>Skills</th>
                        <th>Availability</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($volunteers as $volunteer)
                        <tr>
                            <td class="vk-mono small">{{ $volunteer->volunteer_code }}</td>
                            <td class="fw-semibold">{{ $volunteer->full_name }}</td>
                            <td class="small">{{ $volunteer->email }}</td>
                            <td class="small vk-mono">{{ $volunteer->phone }}</td>
                            <td class="small">{{ $volunteer->city }}, {{ $volunteer->state }}</td>
                            <td class="small">{{ $volunteer->skills }}</td>
                            <td class="small">{{ $volunteer->availability }}</td>
                            <td class="small fw-semibold">{{ $volunteer->status }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-secondary">No volunteers matched the selected filters.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
