<?php $__env->startSection('content'); ?>
    <p>Hello <strong><?php echo e($volunteer->full_name); ?></strong>,</p>
    <p>Great news! Your volunteer profile has been approved and is now <strong>Active</strong> on Volunteer Keepup.</p>
    <p style="background:#0f172a;padding:12px 16px;border-radius:8px;border:1px solid #1e293b;">
        <strong>Volunteer ID:</strong> <?php echo e($volunteer->volunteer_code); ?><br>
        <strong>Skills:</strong> <?php echo e($volunteer->skills); ?><br>
        <strong>Availability:</strong> <?php echo e($volunteer->availability); ?>

    </p>
    <p>Coordinators can now assign you to upcoming community events and shifts matching your skills.</p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Volunteer-Keepup_7083\resources\views/emails/volunteer_approved.blade.php ENDPATH**/ ?>