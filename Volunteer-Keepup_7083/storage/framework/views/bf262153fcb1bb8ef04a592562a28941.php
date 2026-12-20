<div class="vk-brand d-flex align-items-center justify-content-between">
    <a href="<?php echo e(route('dashboard')); ?>" class="d-flex align-items-center gap-3 text-decoration-none text-white">
        <span class="vk-brand-icon">
            <i class="fa-solid fa-hands-holding-child"></i>
        </span>
        <div>
            <div class="fw-bold lh-sm vk-display" style="font-size: 1rem;">Volunteer Keepup</div>
            <div class="d-flex align-items-center gap-2 mt-1" style="font-size: 0.68rem;">
                <span class="vk-status-dot"></span>
                <span class="vk-mono text-info text-uppercase">Command OS</span>
            </div>
        </div>
    </a>
    <?php if(!empty($isOffcanvas)): ?>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    <?php endif; ?>
</div>

<div class="py-2 flex-grow-1">
    <div class="vk-nav-section">Telemetry</div>
    <a href="<?php echo e(route('dashboard')); ?>"
       class="vk-nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
        <i class="fa-solid fa-chart-pie"></i>
        <span>Dashboard</span>
    </a>
    <a href="<?php echo e(route('activities.index')); ?>"
       class="vk-nav-link <?php echo e(request()->routeIs('activities.*') ? 'active' : ''); ?>">
        <i class="fa-solid fa-clock-rotate-left"></i>
        <span>Audit Timeline</span>
    </a>

    <div class="vk-nav-section">Volunteer Network</div>
    <a href="<?php echo e(route('volunteers.index')); ?>"
       class="vk-nav-link <?php echo e(request()->routeIs('volunteers.index') && !request('status') ? 'active' : ''); ?>">
        <i class="fa-solid fa-users"></i>
        <span>All Volunteers</span>
    </a>
    <a href="<?php echo e(route('volunteers.create')); ?>"
       class="vk-nav-link <?php echo e(request()->routeIs('volunteers.create') ? 'active' : ''); ?>">
        <i class="fa-solid fa-user-plus"></i>
        <span>Add Volunteer</span>
    </a>
    <a href="<?php echo e(route('volunteers.index', ['status' => 'Pending'])); ?>"
       class="vk-nav-link <?php echo e(request()->routeIs('volunteers.index') && request('status') === 'Pending' ? 'active' : ''); ?>">
        <i class="fa-solid fa-hourglass-half text-warning"></i>
        <span>Pending Review</span>
    </a>

    <div class="vk-nav-section">Operations</div>
    <a href="<?php echo e(route('events.index')); ?>"
       class="vk-nav-link <?php echo e(request()->routeIs('events.*') ? 'active' : ''); ?>">
        <i class="fa-solid fa-calendar-days text-info"></i>
        <span>Events &amp; Shifts</span>
    </a>
    <a href="<?php echo e(route('hours.index')); ?>"
       class="vk-nav-link <?php echo e(request()->routeIs('hours.*') ? 'active' : ''); ?>">
        <i class="fa-solid fa-stopwatch text-success"></i>
        <span>Service Hours</span>
    </a>
    <a href="<?php echo e(route('certifications.index')); ?>"
       class="vk-nav-link <?php echo e(request()->routeIs('certifications.*') ? 'active' : ''); ?>">
        <i class="fa-solid fa-certificate text-warning"></i>
        <span>Certifications</span>
    </a>

    <div class="vk-nav-section">Governance &amp; Portal</div>
    <?php if(auth()->user()?->isSuperAdmin()): ?>
        <a href="<?php echo e(route('admin-users.index')); ?>"
           class="vk-nav-link <?php echo e(request()->routeIs('admin-users.*') ? 'active' : ''); ?>">
            <i class="fa-solid fa-user-shield text-info"></i>
            <span>Admin Users</span>
        </a>
    <?php endif; ?>
    <a href="<?php echo e(route('apply.create')); ?>" target="_blank" rel="noopener" class="vk-nav-link">
        <i class="fa-solid fa-arrow-up-right-from-square"></i>
        <span>Public Apply Form</span>
    </a>
</div>

<div class="p-3 border-top border-info border-opacity-10">
    <div class="vk-surface-soft rounded-3 p-2 mb-3 d-flex align-items-center gap-2">
        <div class="vk-avatar-fallback" style="width: 36px; height: 36px; font-size: 0.78rem;">
            <?php echo e(mb_strtoupper(mb_substr(auth()->user()->name ?? 'A', 0, 1))); ?>

        </div>
        <div class="overflow-hidden">
            <div class="text-white fw-semibold text-truncate small"><?php echo e(auth()->user()->name); ?></div>
            <div class="d-flex align-items-center gap-1">
                <span class="badge text-bg-<?php echo e(auth()->user()->isSuperAdmin() ? 'info' : 'secondary'); ?> vk-mono" style="font-size: 0.62rem;">
                    <?php echo e(auth()->user()->role); ?>

                </span>
            </div>
        </div>
    </div>
    <form action="<?php echo e(route('logout')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <button type="submit" class="btn btn-vk-glass btn-sm w-100 d-flex align-items-center justify-content-center gap-2">
            <i class="fa-solid fa-power-off text-danger"></i>
            <span>Terminate Session</span>
        </button>
    </form>
</div>
<?php /**PATH D:\laragon\www\Volunteer-Keepup_7083\resources\views/layouts/_sidebar_nav.blade.php ENDPATH**/ ?>