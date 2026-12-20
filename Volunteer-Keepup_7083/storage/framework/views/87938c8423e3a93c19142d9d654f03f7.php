<?php $__env->startSection('title', 'Register Volunteer'); ?>
<?php $__env->startSection('page-title', 'Register New Volunteer'); ?>
<?php $__env->startSection('page-subtitle', 'Enroll a new volunteer profile into the operational directory'); ?>

<?php $__env->startSection('content'); ?>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="<?php echo e(route('volunteers.index')); ?>" class="btn btn-vk-glass btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Volunteers
        </a>
    </div>

    <form action="<?php echo e(route('volunteers.store')); ?>" method="POST" enctype="multipart/form-data" novalidate>
        <?php echo csrf_field(); ?>

        <?php echo $__env->make('volunteers._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="<?php echo e(route('volunteers.index')); ?>" class="btn btn-vk-glass px-4">Cancel</a>
            <button type="submit" class="btn btn-vk-primary px-4">
                <i class="fa-solid fa-floppy-disk me-2"></i>Save Volunteer
            </button>
        </div>
    </form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Volunteer-Keepup_7083\resources\views/volunteers/create.blade.php ENDPATH**/ ?>