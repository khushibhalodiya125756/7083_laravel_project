<?php
    $hasActiveFilters = collect($filters ?? [])->filter(fn ($v) => filled($v))->isNotEmpty();
?>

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
                <?php $__empty_1 = true; $__currentLoopData = $volunteers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $volunteer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="ps-4">
                            <input type="checkbox"
                                   class="form-check-input volunteer-row-checkbox"
                                   value="<?php echo e($volunteer->id); ?>"
                                   aria-label="Select <?php echo e($volunteer->full_name); ?>">
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <?php echo $__env->make('volunteers._avatar', ['volunteer' => $volunteer, 'size' => 'sm'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                <div>
                                    <a href="<?php echo e(route('volunteers.show', $volunteer)); ?>" class="fw-semibold text-white text-decoration-none">
                                        <?php echo e($volunteer->full_name); ?>

                                    </a>
                                    <div class="text-secondary small"><?php echo e($volunteer->gender); ?></div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="vk-code-badge"><?php echo e($volunteer->volunteer_code); ?></span>
                        </td>
                        <td>
                            <div class="small text-light">
                                <i class="fa-regular fa-envelope text-info me-1"></i><?php echo e($volunteer->email); ?>

                            </div>
                            <div class="text-secondary small vk-mono">
                                <i class="fa-solid fa-phone text-secondary me-1"></i><?php echo e($volunteer->phone); ?>

                            </div>
                        </td>
                        <td class="small">
                            <div class="fw-medium text-light"><?php echo e($volunteer->city); ?>, <?php echo e($volunteer->state); ?></div>
                            <div class="text-secondary vk-mono"><?php echo e($volunteer->postal_code); ?></div>
                        </td>
                        <td>
                            <div class="d-flex flex-wrap gap-1" style="max-width: 220px;">
                                <?php $__currentLoopData = array_slice($volunteer->skills_list, 0, 2); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $skill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <span class="vk-skill-pill"><?php echo e($skill); ?></span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php if(count($volunteer->skills_list) > 2): ?>
                                    <span class="vk-chip-count">+<?php echo e(count($volunteer->skills_list) - 2); ?></span>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td class="small text-light"><?php echo e($volunteer->availability); ?></td>
                        <td class="small text-secondary vk-mono"><?php echo e($volunteer->joining_date->format('M d, Y')); ?></td>
                        <td>
                            <span class="badge rounded-pill text-bg-<?php echo e($volunteer->status_badge_class); ?>">
                                <?php echo e($volunteer->status); ?>

                            </span>
                        </td>
                        <td class="text-end pe-4">
                            <div class="btn-group btn-group-sm" role="group" aria-label="Volunteer actions">
                                <a href="<?php echo e(route('volunteers.show', $volunteer)); ?>"
                                   class="btn btn-vk-glass"
                                   title="View Dossier">
                                    <i class="fa-solid fa-eye text-info"></i>
                                </a>
                                <a href="<?php echo e(route('volunteers.badge', $volunteer)); ?>"
                                   class="btn btn-vk-glass"
                                   title="Digital ID Badge">
                                    <i class="fa-solid fa-qrcode text-success"></i>
                                </a>
                                <a href="<?php echo e(route('volunteers.edit', $volunteer)); ?>"
                                   class="btn btn-vk-glass"
                                   title="Edit Volunteer">
                                    <i class="fa-solid fa-pen-to-square text-light"></i>
                                </a>
                                <?php if(auth()->user()?->isSuperAdmin()): ?>
                                    <button type="button"
                                            class="btn btn-vk-glass"
                                            title="Delete Volunteer"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteVolunteerModal"
                                            data-delete-url="<?php echo e(route('volunteers.destroy', $volunteer)); ?>"
                                            data-volunteer-name="<?php echo e($volunteer->full_name); ?>"
                                            data-volunteer-code="<?php echo e($volunteer->volunteer_code); ?>">
                                        <i class="fa-solid fa-trash-can text-danger"></i>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="10" class="text-center py-5">
                            <div class="text-secondary mb-2">
                                <i class="fa-solid fa-users-slash fs-2"></i>
                            </div>
                            <h3 class="h6 fw-bold text-white mb-1">No matching volunteers found</h3>
                            <p class="text-secondary small mb-3">
                                <?php if($hasActiveFilters): ?>
                                    Try adjusting or resetting your search and filter criteria.
                                <?php else: ?>
                                    Get started by registering your first volunteer.
                                <?php endif; ?>
                            </p>
                            <?php if($hasActiveFilters): ?>
                                <a href="<?php echo e(route('volunteers.index')); ?>" class="btn btn-vk-glass btn-sm me-2">
                                    Reset Filters
                                </a>
                            <?php endif; ?>
                            <a href="<?php echo e(route('volunteers.create')); ?>" class="btn btn-vk-primary btn-sm">
                                <i class="fa-solid fa-user-plus me-1"></i> Add Volunteer
                            </a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if($volunteers->hasPages()): ?>
        <div class="px-4 py-3 border-top border-secondary border-opacity-25 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="small text-secondary vk-mono">
                Showing <?php echo e($volunteers->firstItem()); ?>&ndash;<?php echo e($volunteers->lastItem()); ?> of <?php echo e($volunteers->total()); ?> entries
            </div>
            <div>
                <?php echo e($volunteers->links()); ?>

            </div>
        </div>
    <?php endif; ?>
</div>
<?php /**PATH C:\laragon\www\Volunteer-Keepup_7083\resources\views/volunteers/_table.blade.php ENDPATH**/ ?>