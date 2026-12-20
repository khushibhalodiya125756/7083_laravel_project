<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> - Volunteer Keepup</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="<?php echo e(asset('css/admin.css')); ?>" rel="stylesheet">
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <!-- Desktop Sidebar -->
    <aside class="vk-sidebar vk-sidebar-desktop d-none d-lg-flex flex-column">
        <?php echo $__env->make('layouts._sidebar_nav', ['isOffcanvas' => false], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </aside>

    <!-- Mobile Offcanvas Sidebar -->
    <div class="offcanvas offcanvas-start vk-sidebar d-lg-none" tabindex="-1" id="mobileSidebar" aria-label="Navigation menu">
        <div class="d-flex flex-column h-100">
            <?php echo $__env->make('layouts._sidebar_nav', ['isOffcanvas' => true], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>

    <div class="vk-main-wrapper">
        <!-- Top Navigation Bar -->
        <header class="vk-topbar px-3 px-lg-4 py-2">
            <div class="d-flex align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-vk-glass btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-label="Toggle navigation">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <div>
                        <h1 class="h5 mb-0 fw-bold text-white"><?php echo $__env->yieldContent('page-title', 'Dashboard'); ?></h1>
                        <?php if (! empty(trim($__env->yieldContent('page-subtitle')))): ?>
                            <div class="text-secondary small d-none d-sm-block"><?php echo $__env->yieldContent('page-subtitle'); ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 gap-md-3">
                    <span class="vk-telemetry-pill d-none d-xl-inline-flex">
                        <span class="vk-status-dot"></span>
                        <span>IST</span>
                        <span id="vkTelemetryClock">--:--:--</span>
                    </span>

                    <form action="<?php echo e(route('volunteers.index')); ?>" method="GET" class="d-none d-md-flex">
                        <div class="input-group input-group-sm" style="width: 230px;">
                            <span class="input-group-text border-end-0 text-info">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </span>
                            <input type="text"
                                   name="search"
                                   value="<?php echo e(request('search')); ?>"
                                   class="form-control border-start-0"
                                   placeholder="Search registry..."
                                   aria-label="Quick search volunteer">
                        </div>
                    </form>

                    <a href="<?php echo e(route('volunteers.create')); ?>" class="btn btn-vk-primary btn-sm d-inline-flex align-items-center gap-2 px-3">
                        <i class="fa-solid fa-plus"></i>
                        <span class="d-none d-sm-inline">Add Volunteer</span>
                    </a>

                    <div class="dropdown">
                        <button class="btn btn-vk-glass btn-sm dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-user-astronaut text-info"></i>
                            <span class="d-none d-md-inline fw-medium"><?php echo e(auth()->user()->name); ?></span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li class="px-3 py-2 border-bottom border-secondary border-opacity-25">
                                <div class="fw-semibold small text-white"><?php echo e(auth()->user()->name); ?></div>
                                <div class="text-secondary vk-mono" style="font-size: 0.72rem;"><?php echo e(auth()->user()->email); ?></div>
                            </li>
                            <li>
                                <a class="dropdown-item py-2" href="<?php echo e(route('dashboard')); ?>">
                                    <i class="fa-solid fa-gauge-high me-2 text-info"></i> Dashboard
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item py-2" href="<?php echo e(route('volunteers.index')); ?>">
                                    <i class="fa-solid fa-users me-2 text-info"></i> Manage Volunteers
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="<?php echo e(route('logout')); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="dropdown-item py-2 text-danger">
                                        <i class="fa-solid fa-power-off me-2"></i> Sign Out
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Page Content -->
        <main class="p-3 p-lg-4 flex-grow-1 vk-page-enter">
            <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm mb-4" role="alert">
                    <i class="fa-solid fa-circle-check fs-5"></i>
                    <div><?php echo e(session('success')); ?></div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm mb-4" role="alert">
                    <i class="fa-solid fa-triangle-exclamation fs-5"></i>
                    <div><?php echo e(session('error')); ?></div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
                <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" role="alert">
                    <div class="d-flex align-items-center gap-2 fw-semibold mb-1">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>Please correct the highlighted validation errors below:</span>
                    </div>
                    <ul class="mb-0 small ps-3">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </main>

        <footer class="vk-footer px-4 py-3 small d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span>&copy; <?php echo e(date('Y')); ?> Volunteer Keepup India &mdash; Civic Volunteer Operations</span>
            <span class="vk-mono" style="font-size: 0.75rem;">LARAVEL <?php echo e(app()->version()); ?> &bull; BOOTSTRAP 5</span>
        </footer>
    </div>

    <!-- Shared Delete Confirmation Modal -->
    <div class="modal fade" id="deleteVolunteerModal" tabindex="-1" aria-labelledby="deleteVolunteerModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-bottom border-secondary border-opacity-25">
                    <h5 class="modal-title fw-bold text-danger" id="deleteVolunteerModalLabel">
                        <i class="fa-solid fa-triangle-exclamation me-2"></i>Confirm Permanent Deletion
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-3">
                    <p class="mb-2 text-light">
                        Are you sure you want to permanently remove
                        <strong id="deleteVolunteerName" class="text-white">this record</strong>
                        <span id="deleteVolunteerCode" class="vk-code-badge ms-1"></span>?
                    </p>
                    <p class="text-secondary small mb-0">
                        This action permanently removes the record and any associated files and cannot be undone.
                    </p>
                </div>
                <div class="modal-footer border-top border-secondary border-opacity-25">
                    <button type="button" class="btn btn-vk-glass" data-bs-dismiss="modal">Cancel</button>
                    <form id="deleteVolunteerForm" method="POST" action="">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-danger">
                            <i class="fa-solid fa-trash-can me-1"></i> Confirm Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.min.js"></script>
    <script src="<?php echo e(asset('js/admin.js')); ?>"></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\laragon\www\Volunteer-Keepup_7083\resources\views/layouts/app.blade.php ENDPATH**/ ?>