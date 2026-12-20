@extends('layouts.app')

@section('title', $volunteer->full_name)
@section('page-title', 'Volunteer Dossier')
@section('page-subtitle', 'Full profile, service hours, certifications, shifts, and audit history for ' . $volunteer->volunteer_code)

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <a href="{{ route('volunteers.index') }}" class="btn btn-vk-glass btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Volunteers
        </a>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('volunteers.badge', $volunteer) }}" class="btn btn-vk-glass btn-sm px-3">
                <i class="fa-solid fa-qrcode me-1 text-info"></i> Digital ID Badge
            </a>
            <a href="{{ route('volunteers.edit', $volunteer) }}" class="btn btn-vk-primary btn-sm px-3">
                <i class="fa-solid fa-pen-to-square me-1"></i> Edit Profile
            </a>
            @if(auth()->user()?->isSuperAdmin())
                <button type="button"
                        class="btn btn-outline-danger btn-sm px-3"
                        data-bs-toggle="modal"
                        data-bs-target="#deleteVolunteerModal"
                        data-delete-url="{{ route('volunteers.destroy', $volunteer) }}"
                        data-volunteer-name="{{ $volunteer->full_name }}"
                        data-volunteer-code="{{ $volunteer->volunteer_code }}">
                    <i class="fa-solid fa-trash-can me-1"></i> Delete
                </button>
            @endif
        </div>
    </div>

    <!-- Profile Hero Header + Inline QR Pass -->
    <div class="vk-command-ribbon p-4 mb-4">
        <div class="row g-4 align-items-center">
            <div class="col-12 col-lg-9">
                <div class="d-flex flex-column flex-md-row align-items-center align-items-md-start gap-4">
                    @include('volunteers._avatar', ['volunteer' => $volunteer, 'size' => 'lg'])

                    <div class="flex-grow-1 text-center text-md-start">
                        <div class="d-flex flex-wrap justify-content-center justify-content-md-start align-items-center gap-2 mb-2">
                            <h2 class="h4 fw-bold text-white mb-0">{{ $volunteer->full_name }}</h2>
                            <span class="vk-code-badge">{{ $volunteer->volunteer_code }}</span>
                            <span class="badge rounded-pill text-bg-{{ $volunteer->status_badge_class }}">
                                {{ $volunteer->status }}
                            </span>
                            <span class="badge rounded-pill text-bg-info text-dark vk-mono">
                                {{ number_format($totalHours, 1) }} hrs logged
                            </span>
                        </div>

                        <div class="d-flex flex-wrap justify-content-center justify-content-md-start gap-3 text-secondary small mb-3">
                            <span><i class="fa-solid fa-location-dot me-1 text-info"></i>{{ $volunteer->city }}, {{ $volunteer->state }}</span>
                            <span><i class="fa-solid fa-clock me-1 text-success"></i>{{ $volunteer->availability }}</span>
                            <span class="vk-mono"><i class="fa-regular fa-calendar-check me-1 text-info"></i>Joined {{ $volunteer->joining_date->format('M d, Y') }}</span>
                        </div>

                        <div class="d-flex flex-wrap justify-content-center justify-content-md-start gap-2">
                            @foreach($volunteer->skills_list as $skill)
                                <span class="vk-skill-pill">{{ $skill }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-3 text-center text-lg-end">
                <div class="d-inline-flex flex-column align-items-center p-2 vk-surface-soft rounded-3">
                    <div class="vk-qr-box mb-1"
                         data-qr-text="{{ 'VOLUNTEER:' . $volunteer->volunteer_code . '|NAME:' . $volunteer->full_name . '|STATUS:' . $volunteer->status }}">
                        <span class="vk-mono text-dark small">{{ $volunteer->volunteer_code }}</span>
                    </div>
                    <a href="{{ route('volunteers.badge', $volunteer) }}" class="small text-info text-decoration-none vk-mono">
                        Print Pass &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <!-- Personal & Contact Info -->
        <div class="col-12 col-lg-6">
            <div class="vk-card p-4 h-100">
                <h3 class="h6 fw-bold text-white mb-3 pb-2 border-bottom border-secondary border-opacity-25">
                    <i class="fa-solid fa-address-card text-info me-2"></i>Personal &amp; Contact Information
                </h3>

                <dl class="row mb-0 small g-2">
                    <dt class="col-sm-4 text-secondary">Email Address</dt>
                    <dd class="col-sm-8">
                        <a href="mailto:{{ $volunteer->email }}" class="text-info text-decoration-none">{{ $volunteer->email }}</a>
                    </dd>

                    <dt class="col-sm-4 text-secondary">Mobile Number</dt>
                    <dd class="col-sm-8">
                        <a href="tel:{{ $volunteer->phone }}" class="text-light vk-mono text-decoration-none">{{ $volunteer->phone }}</a>
                    </dd>

                    <dt class="col-sm-4 text-secondary">Gender</dt>
                    <dd class="col-sm-8 text-light">{{ $volunteer->gender }}</dd>

                    <dt class="col-sm-4 text-secondary">Date of Birth</dt>
                    <dd class="col-sm-8 text-light">
                        {{ $volunteer->date_of_birth->format('M d, Y') }}
                        @if($volunteer->age !== null)
                            <span class="text-secondary vk-mono">({{ $volunteer->age }} yrs)</span>
                        @endif
                    </dd>

                    <dt class="col-sm-4 text-secondary">Street Address</dt>
                    <dd class="col-sm-8 text-light">{{ $volunteer->address }}</dd>

                    <dt class="col-sm-4 text-secondary">City / State (UT)</dt>
                    <dd class="col-sm-8 text-light">{{ $volunteer->city }}, {{ $volunteer->state }}</dd>

                    <dt class="col-sm-4 text-secondary">PIN Code</dt>
                    <dd class="col-sm-8 text-light vk-mono">{{ $volunteer->postal_code }}</dd>
                </dl>
            </div>
        </div>

        <!-- Engagement & Notes -->
        <div class="col-12 col-lg-6">
            <div class="vk-card p-4 h-100">
                <h3 class="h6 fw-bold text-white mb-3 pb-2 border-bottom border-secondary border-opacity-25">
                    <i class="fa-solid fa-briefcase text-success me-2"></i>Service Details &amp; Notes
                </h3>

                <dl class="row mb-3 small g-2">
                    <dt class="col-sm-4 text-secondary">Volunteer Code</dt>
                    <dd class="col-sm-8"><span class="vk-code-badge">{{ $volunteer->volunteer_code }}</span></dd>

                    <dt class="col-sm-4 text-secondary">Status</dt>
                    <dd class="col-sm-8">
                        <span class="badge rounded-pill text-bg-{{ $volunteer->status_badge_class }}">{{ $volunteer->status }}</span>
                    </dd>

                    <dt class="col-sm-4 text-secondary">Availability</dt>
                    <dd class="col-sm-8 text-light">{{ $volunteer->availability }}</dd>

                    <dt class="col-sm-4 text-secondary">Joining Date</dt>
                    <dd class="col-sm-8 text-light">{{ $volunteer->joining_date->format('F d, Y') }}</dd>

                    <dt class="col-sm-4 text-secondary">Registered By</dt>
                    <dd class="col-sm-8 text-light">{{ $volunteer->registeredBy?->name ?? 'Public Portal / Seeder' }}</dd>

                    <dt class="col-sm-4 text-secondary">Last Updated</dt>
                    <dd class="col-sm-8 text-secondary vk-mono">{{ $volunteer->updated_at->format('M d, Y H:i') }}</dd>
                </dl>

                <div class="p-3 vk-surface-soft rounded-3">
                    <div class="small fw-semibold text-info vk-mono mb-1" style="font-size: 0.72rem;">ADDITIONAL NOTES</div>
                    <p class="small mb-0 text-light">
                        {{ $volunteer->notes ?: 'No additional notes have been recorded for this volunteer.' }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Hours & Certifications Row -->
    <div class="row g-4 mb-4">
        <div class="col-12 col-lg-6">
            <div class="vk-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom border-secondary border-opacity-25">
                    <h3 class="h6 fw-bold text-white mb-0">
                        <i class="fa-solid fa-stopwatch text-info me-2"></i>Service Hours ({{ number_format($totalHours, 1) }} hrs)
                    </h3>
                    <a href="{{ route('hours.index', ['volunteer_id' => $volunteer->id]) }}" class="small text-info text-decoration-none">All &rarr;</a>
                </div>

                <form action="{{ route('hours.store') }}" method="POST" class="row g-2 mb-3 vk-surface-soft p-3 rounded-3">
                    @csrf
                    <input type="hidden" name="volunteer_id" value="{{ $volunteer->id }}">
                    <div class="col-6 col-md-4">
                        <input type="date" name="log_date" value="{{ now()->format('Y-m-d') }}" max="{{ now()->format('Y-m-d') }}" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-6 col-md-3">
                        <input type="number" step="0.25" min="0.25" max="24" name="hours" placeholder="Hours" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-12 col-md-5">
                        <select name="event_id" class="form-select form-select-sm">
                            <option value="">General Service (No Event)</option>
                            @foreach($events as $event)
                                <option value="{{ $event->id }}">{{ $event->event_code }} - {{ $event->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-8">
                        <input type="text" name="activity" placeholder="Activity description..." class="form-control form-control-sm" required>
                    </div>
                    <div class="col-12 col-md-4 d-grid">
                        <button type="submit" class="btn btn-vk-primary btn-sm">Log Hours</button>
                    </div>
                </form>

                @forelse($volunteer->hours->take(5) as $hourLog)
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom border-secondary border-opacity-25 small">
                        <div>
                            <div class="text-white fw-medium">{{ $hourLog->activity }}</div>
                            <div class="text-secondary vk-mono" style="font-size: 0.72rem;">
                                {{ $hourLog->log_date->format('M d, Y') }}
                                @if($hourLog->event)
                                    &bull; {{ $hourLog->event->title }}
                                @endif
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="vk-code-badge">{{ number_format((float) $hourLog->hours, 2) }} hrs</span>
                            <form action="{{ route('hours.destroy', $hourLog) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-vk-glass btn-sm" title="Remove entry">
                                    <i class="fa-solid fa-xmark text-danger"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-secondary small mb-0">No service hours recorded yet.</p>
                @endforelse
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="vk-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom border-secondary border-opacity-25">
                    <h3 class="h6 fw-bold text-white mb-0">
                        <i class="fa-solid fa-certificate text-warning me-2"></i>Certifications &amp; Compliance
                    </h3>
                    <a href="{{ route('certifications.index') }}" class="small text-info text-decoration-none">Manage &rarr;</a>
                </div>

                <form action="{{ route('certifications.store') }}" method="POST" enctype="multipart/form-data" class="row g-2 mb-3 vk-surface-soft p-3 rounded-3">
                    @csrf
                    <input type="hidden" name="volunteer_id" value="{{ $volunteer->id }}">
                    <div class="col-12 col-md-6">
                        <input type="text" name="title" placeholder="Certification title (e.g. CPR)" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <input type="text" name="issuer" placeholder="Issuing body" class="form-control form-control-sm">
                    </div>
                    <div class="col-6 col-md-4">
                        <input type="text" name="credential_number" placeholder="Credential ID" class="form-control form-control-sm">
                    </div>
                    <div class="col-6 col-md-4">
                        <input type="date" name="expiry_date" title="Expiry date" class="form-control form-control-sm">
                    </div>
                    <div class="col-12 col-md-4">
                        <input type="file" name="document" accept=".pdf,.jpg,.jpeg,.png,.webp" class="form-control form-control-sm">
                    </div>
                    <div class="col-12 text-end">
                        <button type="submit" class="btn btn-vk-primary btn-sm px-3">Add Certification</button>
                    </div>
                </form>

                @forelse($volunteer->certifications as $cert)
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom border-secondary border-opacity-25 small gap-2">
                        <div>
                            <div class="text-white fw-semibold">{{ $cert->title }}</div>
                            <div class="text-secondary" style="font-size: 0.75rem;">
                                {{ $cert->issuer ?: 'Verified Credential' }}
                                @if($cert->expiry_date)
                                    &bull; Expires {{ $cert->expiry_date->format('M d, Y') }}
                                @endif
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge text-bg-{{ $cert->compliance_badge_class }}">{{ $cert->compliance_status }}</span>
                            @if($cert->document_url)
                                <a href="{{ $cert->document_url }}" target="_blank" rel="noopener" class="btn btn-vk-glass btn-sm" title="View Document">
                                    <i class="fa-solid fa-file-arrow-down text-info"></i>
                                </a>
                            @endif
                            <form action="{{ route('certifications.destroy', $cert) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-vk-glass btn-sm" title="Remove">
                                    <i class="fa-solid fa-trash-can text-danger"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-secondary small mb-0">No certifications uploaded yet.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Event Assignments & Audit Timeline -->
    <div class="row g-4">
        <div class="col-12 col-lg-6">
            <div class="vk-card p-4 h-100">
                <h3 class="h6 fw-bold text-white mb-3 pb-2 border-bottom border-secondary border-opacity-25">
                    <i class="fa-solid fa-calendar-check text-info me-2"></i>Assigned Events &amp; Shifts
                </h3>
                @forelse($volunteer->assignments as $assignment)
                    <div class="vk-surface-soft rounded-3 p-3 mb-2 d-flex justify-content-between align-items-center gap-2">
                        <div>
                            <a href="{{ route('events.show', $assignment->event) }}" class="fw-semibold text-white text-decoration-none small">
                                {{ $assignment->event->title }}
                            </a>
                            <div class="text-secondary vk-mono" style="font-size: 0.72rem;">
                                {{ $assignment->event->event_date->format('M d, Y') }} &bull; {{ $assignment->role }}
                            </div>
                        </div>
                        <span class="badge text-bg-{{ $assignment->status_badge_class }}">{{ $assignment->status }}</span>
                    </div>
                @empty
                    <p class="text-secondary small mb-0">Not assigned to any events yet.</p>
                @endforelse
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="vk-card p-4 h-100">
                <h3 class="h6 fw-bold text-white mb-3 pb-2 border-bottom border-secondary border-opacity-25">
                    <i class="fa-solid fa-clock-rotate-left text-info me-2"></i>Audit Timeline
                </h3>
                @forelse($timeline as $entry)
                    <div class="py-2 border-bottom border-secondary border-opacity-25 small">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge text-bg-{{ $entry->action_badge_class }} vk-mono" style="font-size: 0.65rem;">
                                {{ strtoupper($entry->action) }}
                            </span>
                            <span class="text-secondary vk-mono" style="font-size: 0.7rem;">{{ $entry->created_at->format('M d, Y H:i') }}</span>
                        </div>
                        <div class="text-light mt-1">{{ $entry->description }}</div>
                        <div class="text-secondary" style="font-size: 0.72rem;">Actor: {{ $entry->actor_name }}</div>
                    </div>
                @empty
                    <p class="text-secondary small mb-0">No activity logged for this profile yet.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
