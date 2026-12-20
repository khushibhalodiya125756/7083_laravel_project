<?php $__env->startSection('title', 'Printable Volunteer Roster'); ?>
<?php $__env->startSection('page-title', 'Printable Volunteer Roster'); ?>
<?php $__env->startSection('page-subtitle', count($volunteers) . ' records ready for export or print'); ?>

<?php $__env->startSection('content'); ?>
    <div class="d-flex justify-content-between align-items-center mb-3 no-print">
        <a href="<?php echo e(route('volunteers.index', array_filter($filters, fn ($v) => filled($v)))); ?>" class="btn btn-vk-glass btn-sm">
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
                <div class="text-secondary small vk-mono">Generated <?php echo e(now()->format('M d, Y H:i')); ?> &bull; Total: <?php echo e($volunteers->count()); ?></div>
            </div>
            <?php if(collect($filters)->filter()->isNotEmpty()): ?>
                <div class="small text-secondary vk-mono">
                    Filters: <?php echo e(collect($filters)->filter()->map(fn ($v, $k) => "$k=$v")->implode(' | ')); ?>

                </div>
            <?php endif; ?>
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
                    <?php $__empty_1 = true; $__currentLoopData = $volunteers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $volunteer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="vk-mono small"><?php echo e($volunteer->volunteer_code); ?></td>
                            <td class="fw-semibold"><?php echo e($volunteer->full_name); ?></td>
                            <td class="small"><?php echo e($volunteer->email); ?></td>
                            <td class="small vk-mono"><?php echo e($volunteer->phone); ?></td>
                            <td class="small"><?php echo e($volunteer->city); ?>, <?php echo e($volunteer->state); ?></td>
                            <td class="small"><?php echo e($volunteer->skills); ?></td>
                            <td class="small"><?php echo e($volunteer->availability); ?></td>
                            <td class="small fw-semibold"><?php echo e($volunteer->status); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="8" class="text-center py-4 text-secondary">No volunteers matched the selected filters.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Volunteer-Keepup_7083\resources\views/volunteers/print.blade.php ENDPATH**/ ?>