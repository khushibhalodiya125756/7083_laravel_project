<?php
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
?>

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
                           value="<?php echo e($volunteerCodeDisplay); ?>"
                           readonly>
                </div>
                <div class="form-text text-secondary">
                    <?php echo e($isEdit ? 'Permanent system-assigned identifier.' : 'Automatically generated upon registration.'); ?>

                </div>
            </div>

            <hr class="my-3 border-secondary border-opacity-25">

            <label for="profile_photo" class="form-label small fw-semibold text-secondary d-block">Profile Photo</label>
            <div class="text-center p-3 vk-surface-soft rounded-3 mb-3">
                <div class="d-inline-block mb-2">
                    <?php echo $__env->make('volunteers._avatar', [
                        'volunteer' => $volunteer ?? null,
                        'size' => 'lg',
                        'idPrefix' => 'photo'
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
                <div class="small text-secondary vk-mono" style="font-size: 0.72rem;">JPG, PNG, or WEBP &bull; MAX 2 MB</div>
            </div>

            <input type="file"
                   id="profile_photo"
                   name="profile_photo"
                   accept="image/jpeg,image/png,image/webp"
                   class="form-control form-control-sm <?php $__errorArgs = ['profile_photo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
            <?php $__errorArgs = ['profile_photo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <div class="invalid-feedback"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

            <?php if($isEdit && $volunteer->profile_photo_url): ?>
                <div class="form-check mt-3">
                    <input class="form-check-input" type="checkbox" value="1" id="remove_photo" name="remove_photo" <?php echo e(old('remove_photo') ? 'checked' : ''); ?>>
                    <label class="form-check-label small text-danger" for="remove_photo">
                        Remove current profile photo
                    </label>
                </div>
            <?php endif; ?>
        </div>

        <div class="vk-card p-4">
            <h2 class="h6 fw-bold text-white mb-3">
                <i class="fa-solid fa-sliders text-success me-2"></i>Status &amp; Availability
            </h2>

            <div class="mb-3">
                <label for="status" class="form-label small fw-semibold text-light">Volunteer Status <span class="text-danger">*</span></label>
                <select id="status" name="status" class="form-select <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                    <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $statusOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($statusOption); ?>" <?php if(old('status', $volunteer->status ?? 'Active') === $statusOption): echo 'selected'; endif; ?>>
                            <?php echo e($statusOption); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="mb-3">
                <label for="availability" class="form-label small fw-semibold text-light">Availability <span class="text-danger">*</span></label>
                <select id="availability" name="availability" class="form-select <?php $__errorArgs = ['availability'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                    <option value="">Select availability...</option>
                    <?php $__currentLoopData = $availabilities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $availabilityOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($availabilityOption); ?>" <?php if(old('availability', $volunteer->availability ?? '') === $availabilityOption): echo 'selected'; endif; ?>>
                            <?php echo e($availabilityOption); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php $__errorArgs = ['availability'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div>
                <label for="joining_date" class="form-label small fw-semibold text-light">Joining Date <span class="text-danger">*</span></label>
                <input type="date"
                       id="joining_date"
                       name="joining_date"
                       value="<?php echo e($currentJoiningDate); ?>"
                       class="form-control <?php $__errorArgs = ['joining_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                       required>
                <?php $__errorArgs = ['joining_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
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
                           value="<?php echo e(old('full_name', $volunteer->full_name ?? '')); ?>"
                           class="form-control <?php $__errorArgs = ['full_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           placeholder="e.g. Aarav Patel"
                           required>
                    <?php $__errorArgs = ['full_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="col-12 col-md-6">
                    <label for="email" class="form-label small fw-semibold text-light">Email Address <span class="text-danger">*</span></label>
                    <input type="email"
                           id="email"
                           name="email"
                           value="<?php echo e(old('email', $volunteer->email ?? '')); ?>"
                           class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           placeholder="volunteer@example.in"
                           required>
                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="col-12 col-md-4">
                    <label for="phone" class="form-label small fw-semibold text-light">Mobile Number <span class="text-danger">*</span></label>
                    <input type="text"
                           id="phone"
                           name="phone"
                           value="<?php echo e(old('phone', $volunteer->phone ?? '')); ?>"
                           class="form-control <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           placeholder="+91 98765 43210"
                           required>
                    <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="col-12 col-md-4">
                    <label for="gender" class="form-label small fw-semibold text-light">Gender <span class="text-danger">*</span></label>
                    <select id="gender" name="gender" class="form-select <?php $__errorArgs = ['gender'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                        <option value="">Select gender...</option>
                        <?php $__currentLoopData = $genders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $genderOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($genderOption); ?>" <?php if(old('gender', $volunteer->gender ?? '') === $genderOption): echo 'selected'; endif; ?>>
                                <?php echo e($genderOption); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php $__errorArgs = ['gender'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="col-12 col-md-4">
                    <label for="date_of_birth" class="form-label small fw-semibold text-light">Date of Birth <span class="text-danger">*</span></label>
                    <input type="date"
                           id="date_of_birth"
                           name="date_of_birth"
                           value="<?php echo e($currentBirthDate); ?>"
                           max="<?php echo e(now()->subDay()->format('Y-m-d')); ?>"
                           class="form-control <?php $__errorArgs = ['date_of_birth'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           required>
                    <?php $__errorArgs = ['date_of_birth'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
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
                           value="<?php echo e(old('address', $volunteer->address ?? '')); ?>"
                           class="form-control <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           placeholder="24 CG Road, Navrangpura"
                           required>
                    <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="col-12 col-md-4">
                    <label for="city" class="form-label small fw-semibold text-light">City <span class="text-danger">*</span></label>
                    <input type="text"
                           id="city"
                           name="city"
                           value="<?php echo e(old('city', $volunteer->city ?? '')); ?>"
                           class="form-control <?php $__errorArgs = ['city'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           placeholder="Ahmedabad"
                           required>
                    <?php $__errorArgs = ['city'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="col-12 col-md-4">
                    <label for="state" class="form-label small fw-semibold text-light">State / UT <span class="text-danger">*</span></label>
                    <input type="text"
                           id="state"
                           name="state"
                           list="indianStatesList"
                           value="<?php echo e(old('state', $volunteer->state ?? '')); ?>"
                           class="form-control <?php $__errorArgs = ['state'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           placeholder="Gujarat"
                           required>
                    <datalist id="indianStatesList">
                        <?php $__currentLoopData = \App\Models\Volunteer::INDIAN_STATES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $indianState): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($indianState); ?>">
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </datalist>
                    <?php $__errorArgs = ['state'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="col-12 col-md-4">
                    <label for="postal_code" class="form-label small fw-semibold text-light">PIN Code <span class="text-danger">*</span></label>
                    <input type="text"
                           id="postal_code"
                           name="postal_code"
                           value="<?php echo e(old('postal_code', $volunteer->postal_code ?? '')); ?>"
                           class="form-control <?php $__errorArgs = ['postal_code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           placeholder="380009"
                           required>
                    <?php $__errorArgs = ['postal_code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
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
                       value="<?php echo e(old('skills', $volunteer->skills ?? '')); ?>"
                       class="form-control <?php $__errorArgs = ['skills'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                       placeholder="e.g. First Aid, Event Coordination, Logistics"
                       required>
                <?php $__errorArgs = ['skills'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                <div class="form-text text-secondary mb-2">Enter comma-separated skills or toggle quick presets below:</div>
                <div class="d-flex flex-wrap gap-1">
                    <?php $__currentLoopData = $suggestedSkills; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $skillOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <button type="button"
                                class="badge rounded-pill vk-skill-chip px-2 py-1 fw-medium"
                                data-skill="<?php echo e($skillOption); ?>">
                            + <?php echo e($skillOption); ?>

                        </button>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <div>
                <label for="notes" class="form-label small fw-semibold text-light">Additional Notes</label>
                <textarea id="notes"
                          name="notes"
                          rows="3"
                          class="form-control <?php $__errorArgs = ['notes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                          placeholder="Certifications, emergency availability, language preferences, or onboarding remarks..."><?php echo e(old('notes', $volunteer->notes ?? '')); ?></textarea>
                <?php $__errorArgs = ['notes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
        </div>
    </div>
</div>
<?php /**PATH C:\laragon\www\Volunteer-Keepup_7083\resources\views/volunteers/_form.blade.php ENDPATH**/ ?>