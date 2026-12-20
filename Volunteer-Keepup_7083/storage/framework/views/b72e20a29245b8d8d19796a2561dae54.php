<?php $__env->startSection('title', 'Audit Timeline'); ?>
<?php $__env->startSection('page-title', 'Audit & Activity Timeline'); ?>
<?php $__env->startSection('page-subtitle', 'Immutable log of volunteer registrations, approvals, shifts, exports, and admin actions'); ?>

<?php $__env->startSection('content'); ?>
    <div class="vk-card p-3 p-lg-4 mb-4">
        <form action="<?php echo e(route('activities.index')); ?>" method="GET" class="row g-2 align-items-end">
            <div class="col-12 col-md-5">
                <label class="form-label small text-secondary mb-1">Search</label>
                <input type="text" name="search" value="<?php echo e($filters['search'] ?? ''); ?>" class="form-control form-control-sm" placeholder="Actor, volunteer, or description...">
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label small text-secondary mb-1">Action</label>
                <select name="action" class="form-select form-select-sm">
                    <option value="">All Actions</option>
                    <?php $__currentLoopData = $actions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $actionOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($actionOption); ?>" <?php if(($filters['action'] ?? '') === $actionOption): echo 'selected'; endif; ?>><?php echo e($actionOption); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small text-secondary mb-1">Module</label>
                <select name="subject_type" class="form-select form-select-sm">
                    <option value="">All Modules</option>
                    <?php $__currentLoopData = $subjectTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $typeOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($typeOption); ?>" <?php if(($filters['subject_type'] ?? '') === $typeOption): echo 'selected'; endif; ?>><?php echo e($typeOption); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-info text-dark btn-sm fw-bold flex-grow-1">Filter</button>
                <a href="<?php echo e(route('activities.index')); ?>" class="btn btn-vk-glass btn-sm">Reset</a>
            </div>
        </form>
    </div>

    <div class="vk-card overflow-hidden">
        <div class="table-responsive">
            <table class="table vk-table align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Timestamp</th>
                        <th>Actor</th>
                        <th>Action</th>
                        <th>Target</th>
                        <th>Description</th>
                        <th class="pe-4">IP</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="ps-4 vk-mono small text-secondary"><?php echo e($log->created_at->format('M d, Y H:i:s')); ?></td>
                            <td class="small fw-semibold text-white"><?php echo e($log->actor_name); ?></td>
                            <td>
                                <span class="badge text-bg-<?php echo e($log->action_badge_class); ?> vk-mono" style="font-size: 0.68rem;">
                                    <?php echo e(strtoupper($log->action)); ?>

                                </span>
                            </td>
                            <td class="small">
                                <span class="vk-code-badge"><?php echo e($log->subject_type); ?></span>
                                <?php if($log->subject_label): ?>
                                    <span class="text-light ms-1"><?php echo e($log->subject_label); ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="small text-light"><?php echo e($log->description); ?></td>
                            <td class="pe-4 vk-mono small text-secondary"><?php echo e($log->ip_address ?: '—'); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-secondary">No activity logs recorded yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if($logs->hasPages()): ?>
            <div class="px-4 py-3 border-top border-secondary border-opacity-25 d-flex justify-content-end">
                <?php echo e($logs->links()); ?>

            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Volunteer-Keepup_7083\resources\views/activities/index.blade.php ENDPATH**/ ?>