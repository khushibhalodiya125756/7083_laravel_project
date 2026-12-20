<?php $__env->startSection('title', 'ID Badge - ' . $volunteer->volunteer_code); ?>
<?php $__env->startSection('page-title', 'Digital Volunteer ID Card'); ?>
<?php $__env->startSection('page-subtitle', 'Scannable identification pass for ' . $volunteer->full_name); ?>

<?php $__env->startSection('content'); ?>
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <a href="<?php echo e(route('volunteers.show', $volunteer)); ?>" class="btn btn-vk-glass btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Dossier
        </a>
        <button type="button" onclick="window.print()" class="btn btn-vk-primary btn-sm px-4">
            <i class="fa-solid fa-print me-2"></i>Print ID Card
        </button>
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6 col-xl-5">
            <div class="vk-id-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="d-flex align-items-center gap-2">
                        <span class="vk-brand-icon" style="width: 36px; height: 36px; font-size: 0.95rem;">
                            <i class="fa-solid fa-hands-holding-child"></i>
                        </span>
                        <div>
                            <div class="fw-bold text-white vk-display lh-1">VOLUNTEER KEEPUP</div>
                            <div class="vk-mono text-info" style="font-size: 0.65rem;">VERIFIED CREDENTIAL PASS</div>
                        </div>
                    </div>
                    <span class="badge rounded-pill text-bg-<?php echo e($volunteer->status_badge_class); ?>">
                        <?php echo e(strtoupper($volunteer->status)); ?>

                    </span>
                </div>

                <div class="d-flex align-items-center gap-3 mb-4">
                    <?php echo $__env->make('volunteers._avatar', ['volunteer' => $volunteer, 'size' => 'lg'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <div>
                        <h2 class="h4 fw-bold text-white mb-1"><?php echo e($volunteer->full_name); ?></h2>
                        <div class="vk-code-badge mb-2"><?php echo e($volunteer->volunteer_code); ?></div>
                        <div class="text-secondary small">
                            <i class="fa-solid fa-location-dot text-info me-1"></i><?php echo e($volunteer->city); ?>, <?php echo e($volunteer->state); ?>

                        </div>
                    </div>
                </div>

                <div class="vk-surface-soft rounded-3 p-3 mb-4">
                    <div class="row g-2 small">
                        <div class="col-6">
                            <div class="text-secondary vk-mono" style="font-size: 0.66rem;">AVAILABILITY</div>
                            <div class="text-light fw-semibold"><?php echo e($volunteer->availability); ?></div>
                        </div>
                        <div class="col-6">
                            <div class="text-secondary vk-mono" style="font-size: 0.66rem;">MEMBER SINCE</div>
                            <div class="text-light vk-mono"><?php echo e($volunteer->joining_date->format('M d, Y')); ?></div>
                        </div>
                        <div class="col-12 mt-2">
                            <div class="text-secondary vk-mono mb-1" style="font-size: 0.66rem;">SKILLS &amp; CLEARANCE</div>
                            <div class="d-flex flex-wrap gap-1">
                                <?php $__currentLoopData = $volunteer->skills_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $skill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <span class="vk-skill-pill"><?php echo e($skill); ?></span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-2 border-top border-secondary border-opacity-25">
                    <div>
                        <div class="vk-mono text-info small fw-semibold">SCAN FOR CHECK-IN</div>
                        <div class="text-secondary small">ID: <?php echo e($volunteer->volunteer_code); ?></div>
                        <div class="text-secondary small"><?php echo e($volunteer->phone); ?></div>
                    </div>
                    <div class="vk-qr-box"
                         data-qr-text="<?php echo e('VOLUNTEER:' . $volunteer->volunteer_code . '|NAME:' . $volunteer->full_name . '|STATUS:' . $volunteer->status); ?>">
                        <span class="vk-mono text-dark small"><?php echo e($volunteer->volunteer_code); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Volunteer-Keepup_7083\resources\views/volunteers/badge.blade.php ENDPATH**/ ?>