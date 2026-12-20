<?php $__env->startSection('title', $volunteer->full_name); ?>
<?php $__env->startSection('page-title', 'Volunteer Dossier'); ?>
<?php $__env->startSection('page-subtitle', 'Full profile, service hours, certifications, shifts, and audit history for ' . $volunteer->volunteer_code); ?>

<?php $__env->startSection('content'); ?>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <a href="<?php echo e(route('volunteers.index')); ?>" class="btn btn-vk-glass btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Volunteers
        </a>
        <div class="d-flex flex-wrap gap-2">
            <a href="<?php echo e(route('volunteers.badge', $volunteer)); ?>" class="btn btn-vk-glass btn-sm px-3">
                <i class="fa-solid fa-qrcode me-1 text-info"></i> Digital ID Badge
            </a>
            <a href="<?php echo e(route('volunteers.edit', $volunteer)); ?>" class="btn btn-vk-primary btn-sm px-3">
                <i class="fa-solid fa-pen-to-square me-1"></i> Edit Profile
            </a>
            <?php if(auth()->user()?->isSuperAdmin()): ?>
                <button type="button"
                        class="btn btn-outline-danger btn-sm px-3"
                        data-bs-toggle="modal"
                        data-bs-target="#deleteVolunteerModal"
                        data-delete-url="<?php echo e(route('volunteers.destroy', $volunteer)); ?>"
                        data-volunteer-name="<?php echo e($volunteer->full_name); ?>"
                        data-volunteer-code="<?php echo e($volunteer->volunteer_code); ?>">
                    <i class="fa-solid fa-trash-can me-1"></i> Delete
                </button>
            <?php endif; ?>
        </div>
    </div>

    <!-- Profile Hero Header + Inline QR Pass -->
    <div class="vk-command-ribbon p-4 mb-4">
        <div class="row g-4 align-items-center">
            <div class="col-12 col-lg-9">
                <div class="d-flex flex-column flex-md-row align-items-center align-items-md-start gap-4">
                    <?php echo $__env->make('volunteers._avatar', ['volunteer' => $volunteer, 'size' => 'lg'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                    <div class="flex-grow-1 text-center text-md-start">
                        <div class="d-flex flex-wrap justify-content-center justify-content-md-start align-items-center gap-2 mb-2">
                            <h2 class="h4 fw-bold text-white mb-0"><?php echo e($volunteer->full_name); ?></h2>
                            <span class="vk-code-badge"><?php echo e($volunteer->volunteer_code); ?></span>
                            <span class="badge rounded-pill text-bg-<?php echo e($volunteer->status_badge_class); ?>">
                                <?php echo e($volunteer->status); ?>

                            </span>
                            <span class="badge rounded-pill text-bg-info text-dark vk-mono">
                                <?php echo e(number_format($totalHours, 1)); ?> hrs logged
                            </span>
                        </div>

                        <div class="d-flex flex-wrap justify-content-center justify-content-md-start gap-3 text-secondary small mb-3">
                            <span><i class="fa-solid fa-location-dot me-1 text-info"></i><?php echo e($volunteer->city); ?>, <?php echo e($volunteer->state); ?></span>
                            <span><i class="fa-solid fa-clock me-1 text-success"></i><?php echo e($volunteer->availability); ?></span>
                            <span class="vk-mono"><i class="fa-regular fa-calendar-check me-1 text-info"></i>Joined <?php echo e($volunteer->joining_date->format('M d, Y')); ?></span>
                        </div>

                        <div class="d-flex flex-wrap justify-content-center justify-content-md-start gap-2">
                            <?php $__currentLoopData = $volunteer->skills_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $skill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <span class="vk-skill-pill"><?php echo e($skill); ?></span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-3 text-center text-lg-end">
                <div class="d-inline-flex flex-column align-items-center p-2 vk-surface-soft rounded-3">
                    <div class="vk-qr-box mb-1"
                         data-qr-text="<?php echo e('VOLUNTEER:' . $volunteer->volunteer_code . '|NAME:' . $volunteer->full_name . '|STATUS:' . $volunteer->status); ?>">
                        <span class="vk-mono text-dark small"><?php echo e($volunteer->volunteer_code); ?></span>
                    </div>
                    <a href="<?php echo e(route('volunteers.badge', $volunteer)); ?>" class="small text-info text-decoration-none vk-mono">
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
                        <a href="mailto:<?php echo e($volunteer->email); ?>" class="text-info text-decoration-none"><?php echo e($volunteer->email); ?></a>
                    </dd>

                    <dt class="col-sm-4 text-secondary">Mobile Number</dt>
                    <dd class="col-sm-8">
                        <a href="tel:<?php echo e($volunteer->phone); ?>" class="text-light vk-mono text-decoration-none"><?php echo e($volunteer->phone); ?></a>
                    </dd>

                    <dt class="col-sm-4 text-secondary">Gender</dt>
                    <dd class="col-sm-8 text-light"><?php echo e($volunteer->gender); ?></dd>

                    <dt class="col-sm-4 text-secondary">Date of Birth</dt>
                    <dd class="col-sm-8 text-light">
                        <?php echo e($volunteer->date_of_birth->format('M d, Y')); ?>

                        <?php if($volunteer->age !== null): ?>
                            <span class="text-secondary vk-mono">(<?php echo e($volunteer->age); ?> yrs)</span>
                        <?php endif; ?>
                    </dd>

                    <dt class="col-sm-4 text-secondary">Street Address</dt>
                    <dd class="col-sm-8 text-light"><?php echo e($volunteer->address); ?></dd>

                    <dt class="col-sm-4 text-secondary">City / State (UT)</dt>
                    <dd class="col-sm-8 text-light"><?php echo e($volunteer->city); ?>, <?php echo e($volunteer->state); ?></dd>

                    <dt class="col-sm-4 text-secondary">PIN Code</dt>
                    <dd class="col-sm-8 text-light vk-mono"><?php echo e($volunteer->postal_code); ?></dd>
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
                    <dd class="col-sm-8"><span class="vk-code-badge"><?php echo e($volunteer->volunteer_code); ?></span></dd>

                    <dt class="col-sm-4 text-secondary">Status</dt>
                    <dd class="col-sm-8">
                        <span class="badge rounded-pill text-bg-<?php echo e($volunteer->status_badge_class); ?>"><?php echo e($volunteer->status); ?></span>
                    </dd>

                    <dt class="col-sm-4 text-secondary">Availability</dt>
                    <dd class="col-sm-8 text-light"><?php echo e($volunteer->availability); ?></dd>

                    <dt class="col-sm-4 text-secondary">Joining Date</dt>
                    <dd class="col-sm-8 text-light"><?php echo e($volunteer->joining_date->format('F d, Y')); ?></dd>

                    <dt class="col-sm-4 text-secondary">Registered By</dt>
                    <dd class="col-sm-8 text-light"><?php echo e($volunteer->registeredBy?->name ?? 'Public Portal / Seeder'); ?></dd>

                    <dt class="col-sm-4 text-secondary">Last Updated</dt>
                    <dd class="col-sm-8 text-secondary vk-mono"><?php echo e($volunteer->updated_at->format('M d, Y H:i')); ?></dd>
                </dl>

                <div class="p-3 vk-surface-soft rounded-3">
                    <div class="small fw-semibold text-info vk-mono mb-1" style="font-size: 0.72rem;">ADDITIONAL NOTES</div>
                    <p class="small mb-0 text-light">
                        <?php echo e($volunteer->notes ?: 'No additional notes have been recorded for this volunteer.'); ?>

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
                        <i class="fa-solid fa-stopwatch text-info me-2"></i>Service Hours (<?php echo e(number_format($totalHours, 1)); ?> hrs)
                    </h3>
                    <a href="<?php echo e(route('hours.index', ['volunteer_id' => $volunteer->id])); ?>" class="small text-info text-decoration-none">All &rarr;</a>
                </div>

                <form action="<?php echo e(route('hours.store')); ?>" method="POST" class="row g-2 mb-3 vk-surface-soft p-3 rounded-3">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="volunteer_id" value="<?php echo e($volunteer->id); ?>">
                    <div class="col-6 col-md-4">
                        <input type="date" name="log_date" value="<?php echo e(now()->format('Y-m-d')); ?>" max="<?php echo e(now()->format('Y-m-d')); ?>" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-6 col-md-3">
                        <input type="number" step="0.25" min="0.25" max="24" name="hours" placeholder="Hours" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-12 col-md-5">
                        <select name="event_id" class="form-select form-select-sm">
                            <option value="">General Service (No Event)</option>
                            <?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($event->id); ?>"><?php echo e($event->event_code); ?> - <?php echo e($event->title); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-8">
                        <input type="text" name="activity" placeholder="Activity description..." class="form-control form-control-sm" required>
                    </div>
                    <div class="col-12 col-md-4 d-grid">
                        <button type="submit" class="btn btn-vk-primary btn-sm">Log Hours</button>
                    </div>
                </form>

                <?php $__empty_1 = true; $__currentLoopData = $volunteer->hours->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hourLog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom border-secondary border-opacity-25 small">
                        <div>
                            <div class="text-white fw-medium"><?php echo e($hourLog->activity); ?></div>
                            <div class="text-secondary vk-mono" style="font-size: 0.72rem;">
                                <?php echo e($hourLog->log_date->format('M d, Y')); ?>

                                <?php if($hourLog->event): ?>
                                    &bull; <?php echo e($hourLog->event->title); ?>

                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="vk-code-badge"><?php echo e(number_format((float) $hourLog->hours, 2)); ?> hrs</span>
                            <form action="<?php echo e(route('hours.destroy', $hourLog)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-vk-glass btn-sm" title="Remove entry">
                                    <i class="fa-solid fa-xmark text-danger"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-secondary small mb-0">No service hours recorded yet.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="vk-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom border-secondary border-opacity-25">
                    <h3 class="h6 fw-bold text-white mb-0">
                        <i class="fa-solid fa-certificate text-warning me-2"></i>Certifications &amp; Compliance
                    </h3>
                    <a href="<?php echo e(route('certifications.index')); ?>" class="small text-info text-decoration-none">Manage &rarr;</a>
                </div>

                <form action="<?php echo e(route('certifications.store')); ?>" method="POST" enctype="multipart/form-data" class="row g-2 mb-3 vk-surface-soft p-3 rounded-3">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="volunteer_id" value="<?php echo e($volunteer->id); ?>">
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

                <?php $__empty_1 = true; $__currentLoopData = $volunteer->certifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom border-secondary border-opacity-25 small gap-2">
                        <div>
                            <div class="text-white fw-semibold"><?php echo e($cert->title); ?></div>
                            <div class="text-secondary" style="font-size: 0.75rem;">
                                <?php echo e($cert->issuer ?: 'Verified Credential'); ?>

                                <?php if($cert->expiry_date): ?>
                                    &bull; Expires <?php echo e($cert->expiry_date->format('M d, Y')); ?>

                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge text-bg-<?php echo e($cert->compliance_badge_class); ?>"><?php echo e($cert->compliance_status); ?></span>
                            <?php if($cert->document_url): ?>
                                <a href="<?php echo e($cert->document_url); ?>" target="_blank" rel="noopener" class="btn btn-vk-glass btn-sm" title="View Document">
                                    <i class="fa-solid fa-file-arrow-down text-info"></i>
                                </a>
                            <?php endif; ?>
                            <form action="<?php echo e(route('certifications.destroy', $cert)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-vk-glass btn-sm" title="Remove">
                                    <i class="fa-solid fa-trash-can text-danger"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-secondary small mb-0">No certifications uploaded yet.</p>
                <?php endif; ?>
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
                <?php $__empty_1 = true; $__currentLoopData = $volunteer->assignments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assignment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="vk-surface-soft rounded-3 p-3 mb-2 d-flex justify-content-between align-items-center gap-2">
                        <div>
                            <a href="<?php echo e(route('events.show', $assignment->event)); ?>" class="fw-semibold text-white text-decoration-none small">
                                <?php echo e($assignment->event->title); ?>

                            </a>
                            <div class="text-secondary vk-mono" style="font-size: 0.72rem;">
                                <?php echo e($assignment->event->event_date->format('M d, Y')); ?> &bull; <?php echo e($assignment->role); ?>

                            </div>
                        </div>
                        <span class="badge text-bg-<?php echo e($assignment->status_badge_class); ?>"><?php echo e($assignment->status); ?></span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-secondary small mb-0">Not assigned to any events yet.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="vk-card p-4 h-100">
                <h3 class="h6 fw-bold text-white mb-3 pb-2 border-bottom border-secondary border-opacity-25">
                    <i class="fa-solid fa-clock-rotate-left text-info me-2"></i>Audit Timeline
                </h3>
                <?php $__empty_1 = true; $__currentLoopData = $timeline; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $entry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="py-2 border-bottom border-secondary border-opacity-25 small">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge text-bg-<?php echo e($entry->action_badge_class); ?> vk-mono" style="font-size: 0.65rem;">
                                <?php echo e(strtoupper($entry->action)); ?>

                            </span>
                            <span class="text-secondary vk-mono" style="font-size: 0.7rem;"><?php echo e($entry->created_at->format('M d, Y H:i')); ?></span>
                        </div>
                        <div class="text-light mt-1"><?php echo e($entry->description); ?></div>
                        <div class="text-secondary" style="font-size: 0.72rem;">Actor: <?php echo e($entry->actor_name); ?></div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-secondary small mb-0">No activity logged for this profile yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Volunteer-Keepup_7083\resources\views/volunteers/show.blade.php ENDPATH**/ ?>