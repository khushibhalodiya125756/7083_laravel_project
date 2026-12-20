@php
    $hasActiveFilters = collect($filters ?? [])->filter(fn ($v) => filled($v))->isNotEmpty();
@endphp

<div class="vk-card overflow-hidden">
    <div class="table-responsive">
        <table class="table vk-table align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4" style="width: 42px;">
                        <input type="checkbox" class="form-check-input" id="selectAllVolunteers" aria-label="Select all volunteers on page">
                    </th>
                    <th>Volunteer</th>
                    <th>Volunteer ID</th>
                    <th>Contact Details</th>
                    <th>Location</th>
                    <th>Skills &amp; Expertise</th>
                    <th>Availability</th>
                    <th>Joining Date</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($volunteers as $volunteer)
                    <tr>
                        <td class="ps-4">
                            <input type="checkbox"
                                   class="form-check-input volunteer-row-checkbox"
                                   value="{{ $volunteer->id }}"
                                   aria-label="Select {{ $volunteer->full_name }}">
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                @include('volunteers._avatar', ['volunteer' => $volunteer, 'size' => 'sm'])
                                <div>
                                    <a href="{{ route('volunteers.show', $volunteer) }}" class="fw-semibold text-white text-decoration-none">
                                        {{ $volunteer->full_name }}
                                    </a>
                                    <div class="text-secondary small">{{ $volunteer->gender }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="vk-code-badge">{{ $volunteer->volunteer_code }}</span>
                        </td>
                        <td>
                            <div class="small text-light">
                                <i class="fa-regular fa-envelope text-info me-1"></i>{{ $volunteer->email }}
                            </div>
                            <div class="text-secondary small vk-mono">
                                <i class="fa-solid fa-phone text-secondary me-1"></i>{{ $volunteer->phone }}
                            </div>
                        </td>
                        <td class="small">
                            <div class="fw-medium text-light">{{ $volunteer->city }}, {{ $volunteer->state }}</div>
                            <div class="text-secondary vk-mono">{{ $volunteer->postal_code }}</div>
                        </td>
                        <td>
                            <div class="d-flex flex-wrap gap-1" style="max-width: 220px;">
                                @foreach(array_slice($volunteer->skills_list, 0, 2) as $skill)
                                    <span class="vk-skill-pill">{{ $skill }}</span>
                                @endforeach
                                @if(count($volunteer->skills_list) > 2)
                                    <span class="vk-chip-count">+{{ count($volunteer->skills_list) - 2 }}</span>
                                @endif
                            </div>
                        </td>
                        <td class="small text-light">{{ $volunteer->availability }}</td>
                        <td class="small text-secondary vk-mono">{{ $volunteer->joining_date->format('M d, Y') }}</td>
                        <td>
                            <span class="badge rounded-pill text-bg-{{ $volunteer->status_badge_class }}">
                                {{ $volunteer->status }}
                            </span>
                        </td>
                        <td class="text-end pe-4">
                            <div class="btn-group btn-group-sm" role="group" aria-label="Volunteer actions">
                                <a href="{{ route('volunteers.show', $volunteer) }}"
                                   class="btn btn-vk-glass"
                                   title="View Dossier">
                                    <i class="fa-solid fa-eye text-info"></i>
                                </a>
                                <a href="{{ route('volunteers.badge', $volunteer) }}"
                                   class="btn btn-vk-glass"
                                   title="Digital ID Badge">
                                    <i class="fa-solid fa-qrcode text-success"></i>
                                </a>
                                <a href="{{ route('volunteers.edit', $volunteer) }}"
                                   class="btn btn-vk-glass"
                                   title="Edit Volunteer">
                                    <i class="fa-solid fa-pen-to-square text-light"></i>
                                </a>
                                @if(auth()->user()?->isSuperAdmin())
                                    <button type="button"
                                            class="btn btn-vk-glass"
                                            title="Delete Volunteer"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteVolunteerModal"
                                            data-delete-url="{{ route('volunteers.destroy', $volunteer) }}"
                                            data-volunteer-name="{{ $volunteer->full_name }}"
                                            data-volunteer-code="{{ $volunteer->volunteer_code }}">
                                        <i class="fa-solid fa-trash-can text-danger"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center py-5">
                            <div class="text-secondary mb-2">
                                <i class="fa-solid fa-users-slash fs-2"></i>
                            </div>
                            <h3 class="h6 fw-bold text-white mb-1">No matching volunteers found</h3>
                            <p class="text-secondary small mb-3">
                                @if($hasActiveFilters)
                                    Try adjusting or resetting your search and filter criteria.
                                @else
                                    Get started by registering your first volunteer.
                                @endif
                            </p>
                            @if($hasActiveFilters)
                                <a href="{{ route('volunteers.index') }}" class="btn btn-vk-glass btn-sm me-2">
                                    Reset Filters
                                </a>
                            @endif
                            <a href="{{ route('volunteers.create') }}" class="btn btn-vk-primary btn-sm">
                                <i class="fa-solid fa-user-plus me-1"></i> Add Volunteer
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($volunteers->hasPages())
        <div class="px-4 py-3 border-top border-secondary border-opacity-25 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="small text-secondary vk-mono">
                Showing {{ $volunteers->firstItem() }}&ndash;{{ $volunteers->lastItem() }} of {{ $volunteers->total() }} entries
            </div>
            <div>
                {{ $volunteers->links() }}
            </div>
        </div>
    @endif
</div>
