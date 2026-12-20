<?php
    $size = $size ?? 'sm';
    $photoUrl = $volunteer?->profile_photo_url;
    $initials = $volunteer?->initials ?? 'VK';
    $name = $volunteer?->full_name ?? 'Volunteer';
    $imgClass = $size === 'lg' ? 'vk-avatar-lg' : 'vk-avatar';
    $fallbackClass = $size === 'lg' ? 'vk-avatar-lg-fallback' : 'vk-avatar-fallback';
?>

<?php if($photoUrl): ?>
    <img src="<?php echo e($photoUrl); ?>" alt="<?php echo e($name); ?>" class="<?php echo e($imgClass); ?>" <?php if(!empty($idPrefix)): ?> id="<?php echo e($idPrefix); ?>Preview" <?php endif; ?>>
    <?php if(!empty($idPrefix)): ?>
        <span class="<?php echo e($fallbackClass); ?> d-none" id="<?php echo e($idPrefix); ?>Fallback"><?php echo e($initials); ?></span>
    <?php endif; ?>
<?php else: ?>
    <?php if(!empty($idPrefix)): ?>
        <img src="" alt="<?php echo e($name); ?>" class="<?php echo e($imgClass); ?> d-none" id="<?php echo e($idPrefix); ?>Preview">
    <?php endif; ?>
    <span class="<?php echo e($fallbackClass); ?>" <?php if(!empty($idPrefix)): ?> id="<?php echo e($idPrefix); ?>Fallback" <?php endif; ?>><?php echo e($initials); ?></span>
<?php endif; ?>
<?php /**PATH C:\laragon\www\Volunteer-Keepup_7083\resources\views/volunteers/_avatar.blade.php ENDPATH**/ ?>