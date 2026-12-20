<?php $__env->startSection('title', 'Edit ' . $volunteer->full_name); ?>
<?php $__env->startSection('page-title', 'Edit Volunteer'); ?>
<?php $__env->startSection('page-subtitle', $volunteer->full_name . ' (' . $volunteer->volunteer_code . ')'); ?>

<?php $__env->startSection('content'); ?>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <a href="<?php echo e(route('volunteers.index')); ?>" class="btn btn-vk-glass btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Volunteers
        </a>
        <a href="<?php echo e(route('volunteers.show', $volunteer)); ?>" class="btn btn-vk-glass btn-sm">
            <i class="fa-solid fa-eye me-1 text-info"></i> View Profile
        </a>
    </div>

    <form action="<?php echo e(route('volunteers.update', $volunteer)); ?>" method="POST" enctype="multipart/form-data" novalidate>
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <?php echo $__env->make('volunteers._form', ['volunteer' => $volunteer], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="<?php echo e(route('volunteers.show', $volunteer)); ?>" class="btn btn-vk-glass px-4">Cancel</a>
            <button type="submit" class="btn btn-vk-primary px-4">
                <i class="fa-solid fa-check me-2"></i>Update Volunteer
            </button>
        </div>
    </form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Volunteer-Keepup_7083\resources\views/volunteers/edit.blade.php ENDPATH**/ ?>