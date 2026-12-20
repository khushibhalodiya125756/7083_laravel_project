@php
    $isEdit = isset($volunteer);
    $volunteerCodeDisplay = $isEdit ? $volunteer->volunteer_code : ($nextVolunteerCode ?? 'Auto-generated');
    $currentJoiningDate = old(
        'joining_date',
        $isEdit && $volunteer->joining_date ? $volunteer->joining_date->format('Y-m-d') : now()->format('Y-m-d')
    );
    $currentBirthDate = old(
        'date_of_birth',
        $isEdit && $volunteer->date_of_birth ? $volunteer->date_of_birth->format('Y-m-d') : ''
    );
@endphp

<div class="row g-4">
    <!-- Left Column: Profile Photo & Identity -->
    <div class="col-12 col-lg-4">
        <div class="vk-card p-4 mb-4">
            <h2 class="h6 fw-bold text-white mb-3">
                <i class="fa-solid fa-id-badge text-info me-2"></i>Volunteer Identity
            </h2>

            <div class="mb-3">
                <label class="form-label small fw-semibold text-secondary">Volunteer ID</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-hashtag text-info"></i></span>
                    <input type="text"
                           class="form-control fw-semibold vk-mono"
                           value="{{ $volunteerCodeDisplay }}"
                           readonly>
                </div>
                <div class="form-text text-secondary">
                    {{ $isEdit ? 'Permanent system-assigned identifier.' : 'Automatically generated upon registration.' }}
                </div>
            </div>

            <hr class="my-3 border-secondary border-opacity-25">

            <label for="profile_photo" class="form-label small fw-semibold text-secondary d-block">Profile Photo</label>
            <div class="text-center p-3 vk-surface-soft rounded-3 mb-3">
                <div class="d-inline-block mb-2">
                    @include('volunteers._avatar', [
                        'volunteer' => $volunteer ?? null,
                        'size' => 'lg',
                        'idPrefix' => 'photo'
                    ])
                </div>
                <div class="small text-secondary vk-mono" style="font-size: 0.72rem;">JPG, PNG, or WEBP &bull; MAX 2 MB</div>
            </div>

            <input type="file"
                   id="profile_photo"
                   name="profile_photo"
                   accept="image/jpeg,image/png,image/webp"
                   class="form-control form-control-sm @error('profile_photo') is-invalid @enderror">
            @error('profile_photo')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            @if($isEdit && $volunteer->profile_photo_url)
                <div class="form-check mt-3">
                    <input class="form-check-input" type="checkbox" value="1" id="remove_photo" name="remove_photo" {{ old('remove_photo') ? 'checked' : '' }}>
                    <label class="form-check-label small text-danger" for="remove_photo">
                        Remove current profile photo
                    </label>
                </div>
            @endif
        </div>

        <div class="vk-card p-4">
            <h2 class="h6 fw-bold text-white mb-3">
                <i class="fa-solid fa-sliders text-success me-2"></i>Status &amp; Availability
            </h2>

            <div class="mb-3">
                <label for="status" class="form-label small fw-semibold text-light">Volunteer Status <span class="text-danger">*</span></label>
                <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                    @foreach($statuses as $statusOption)
                        <option value="{{ $statusOption }}" @selected(old('status', $volunteer->status ?? 'Active') === $statusOption)>
                            {{ $statusOption }}
                        </option>
                    @endforeach
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="availability" class="form-label small fw-semibold text-light">Availability <span class="text-danger">*</span></label>
                <select id="availability" name="availability" class="form-select @error('availability') is-invalid @enderror" required>
                    <option value="">Select availability...</option>
                    @foreach($availabilities as $availabilityOption)
                        <option value="{{ $availabilityOption }}" @selected(old('availability', $volunteer->availability ?? '') === $availabilityOption)>
                            {{ $availabilityOption }}
                        </option>
                    @endforeach
                </select>
                @error('availability')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label for="joining_date" class="form-label small fw-semibold text-light">Joining Date <span class="text-danger">*</span></label>
                <input type="date"
                       id="joining_date"
                       name="joining_date"
                       value="{{ $currentJoiningDate }}"
                       class="form-control @error('joining_date') is-invalid @enderror"
                       required>
                @error('joining_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    <!-- Right Column: Personal Info, Address, Skills & Notes -->
    <div class="col-12 col-lg-8">
        <div class="vk-card p-4 mb-4">
            <h2 class="h6 fw-bold text-white mb-3">
                <i class="fa-solid fa-user text-info me-2"></i>Personal &amp; Contact Information
            </h2>

            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label for="full_name" class="form-label small fw-semibold text-light">Full Name <span class="text-danger">*</span></label>
                    <input type="text"
                           id="full_name"
                           name="full_name"
                           value="{{ old('full_name', $volunteer->full_name ?? '') }}"
                           class="form-control @error('full_name') is-invalid @enderror"
                           placeholder="e.g. Aarav Patel"
                           required>
                    @error('full_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-6">
                    <label for="email" class="form-label small fw-semibold text-light">Email Address <span class="text-danger">*</span></label>
                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email', $volunteer->email ?? '') }}"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="volunteer@example.in"
                           required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-4">
                    <label for="phone" class="form-label small fw-semibold text-light">Mobile Number <span class="text-danger">*</span></label>
                    <input type="text"
                           id="phone"
                           name="phone"
                           value="{{ old('phone', $volunteer->phone ?? '') }}"
                           class="form-control @error('phone') is-invalid @enderror"
                           placeholder="+91 98765 43210"
                           required>
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-4">
                    <label for="gender" class="form-label small fw-semibold text-light">Gender <span class="text-danger">*</span></label>
                    <select id="gender" name="gender" class="form-select @error('gender') is-invalid @enderror" required>
                        <option value="">Select gender...</option>
                        @foreach($genders as $genderOption)
                            <option value="{{ $genderOption }}" @selected(old('gender', $volunteer->gender ?? '') === $genderOption)>
                                {{ $genderOption }}
                            </option>
                        @endforeach
                    </select>
                    @error('gender')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-4">
                    <label for="date_of_birth" class="form-label small fw-semibold text-light">Date of Birth <span class="text-danger">*</span></label>
                    <input type="date"
                           id="date_of_birth"
                           name="date_of_birth"
                           value="{{ $currentBirthDate }}"
                           max="{{ now()->subDay()->format('Y-m-d') }}"
                           class="form-control @error('date_of_birth') is-invalid @enderror"
                           required>
                    @error('date_of_birth')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="vk-card p-4 mb-4">
            <h2 class="h6 fw-bold text-white mb-3">
                <i class="fa-solid fa-map-location-dot text-info me-2"></i>Residential Address
            </h2>

            <div class="row g-3">
                <div class="col-12">
                    <label for="address" class="form-label small fw-semibold text-light">Street Address <span class="text-danger">*</span></label>
                    <input type="text"
                           id="address"
                           name="address"
                           value="{{ old('address', $volunteer->address ?? '') }}"
                           class="form-control @error('address') is-invalid @enderror"
                           placeholder="24 CG Road, Navrangpura"
                           required>
                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-4">
                    <label for="city" class="form-label small fw-semibold text-light">City <span class="text-danger">*</span></label>
                    <input type="text"
                           id="city"
                           name="city"
                           value="{{ old('city', $volunteer->city ?? '') }}"
                           class="form-control @error('city') is-invalid @enderror"
                           placeholder="Ahmedabad"
                           required>
                    @error('city')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-4">
                    <label for="state" class="form-label small fw-semibold text-light">State / UT <span class="text-danger">*</span></label>
                    <input type="text"
                           id="state"
                           name="state"
                           list="indianStatesList"
                           value="{{ old('state', $volunteer->state ?? '') }}"
                           class="form-control @error('state') is-invalid @enderror"
                           placeholder="Gujarat"
                           required>
                    <datalist id="indianStatesList">
                        @foreach(\App\Models\Volunteer::INDIAN_STATES as $indianState)
                            <option value="{{ $indianState }}">
                        @endforeach
                    </datalist>
                    @error('state')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-4">
                    <label for="postal_code" class="form-label small fw-semibold text-light">PIN Code <span class="text-danger">*</span></label>
                    <input type="text"
                           id="postal_code"
                           name="postal_code"
                           value="{{ old('postal_code', $volunteer->postal_code ?? '') }}"
                           class="form-control @error('postal_code') is-invalid @enderror"
                           placeholder="380009"
                           required>
                    @error('postal_code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="vk-card p-4">
            <h2 class="h6 fw-bold text-white mb-3">
                <i class="fa-solid fa-star text-warning me-2"></i>Skills, Expertise &amp; Additional Notes
            </h2>

            <div class="mb-3">
                <label for="skills" class="form-label small fw-semibold text-light">
                    Skills &amp; Expertise <span class="text-danger">*</span>
                </label>
                <input type="text"
                       id="skills"
                       name="skills"
                       value="{{ old('skills', $volunteer->skills ?? '') }}"
                       class="form-control @error('skills') is-invalid @enderror"
                       placeholder="e.g. First Aid, Event Coordination, Logistics"
                       required>
                @error('skills')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="form-text text-secondary mb-2">Enter comma-separated skills or toggle quick presets below:</div>
                <div class="d-flex flex-wrap gap-1">
                    @foreach($suggestedSkills as $skillOption)
                        <button type="button"
                                class="badge rounded-pill vk-skill-chip px-2 py-1 fw-medium"
                                data-skill="{{ $skillOption }}">
                            + {{ $skillOption }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div>
                <label for="notes" class="form-label small fw-semibold text-light">Additional Notes</label>
                <textarea id="notes"
                          name="notes"
                          rows="3"
                          class="form-control @error('notes') is-invalid @enderror"
                          placeholder="Certifications, emergency availability, language preferences, or onboarding remarks...">{{ old('notes', $volunteer->notes ?? '') }}</textarea>
                @error('notes')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
</div>
