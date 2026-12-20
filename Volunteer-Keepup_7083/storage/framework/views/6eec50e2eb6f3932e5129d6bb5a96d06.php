<?php $__env->startSection('title', 'Volunteers Directory'); ?>
<?php $__env->startSection('page-title', 'Volunteers Directory'); ?>
<?php $__env->startSection('page-subtitle', 'Live search, multi-filter matrix, bulk actions, and CSV/print exports'); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $activeQuery = array_filter($filters, fn ($v) => filled($v));
        $hasActiveFilters = count($activeQuery) > 0;
    ?>

    <!-- Search & Filter Panel -->
    <div class="vk-card p-3 p-lg-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h2 class="h6 fw-bold text-white mb-0">
                    <i class="fa-solid fa-filter text-info me-2"></i>Search &amp; Filter Matrix
                </h2>
                <div class="text-secondary small">Instant live filtering by name, email, mobile, code, city, gender, skills, or status</div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a id="exportCsvBtn" href="<?php echo e(route('volunteers.export', $activeQuery)); ?>" class="btn btn-vk-glass btn-sm">
                    <i class="fa-solid fa-file-csv me-1 text-success"></i> Export CSV
                </a>
                <a id="printRosterBtn" href="<?php echo e(route('volunteers.print', $activeQuery)); ?>" target="_blank" rel="noopener" class="btn btn-vk-glass btn-sm">
                    <i class="fa-solid fa-print me-1 text-info"></i> Print Roster
                </a>
                <a href="<?php echo e(route('volunteers.create')); ?>" class="btn btn-vk-primary btn-sm">
                    <i class="fa-solid fa-user-plus me-1"></i> Register Volunteer
                </a>
            </div>
        </div>

        <form id="volunteerFilterForm" action="<?php echo e(route('volunteers.index')); ?>" method="GET" class="row g-2 g-md-3 align-items-end">
            <div class="col-12 col-md-6 col-xl-4">
                <label for="search" class="form-label small fw-semibold text-secondary mb-1">Live Search</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text text-info">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </span>
                    <input type="text"
                           id="search"
                           name="search"
                           value="<?php echo e($filters['search'] ?? ''); ?>"
                           class="form-control"
                           placeholder="Type name, email, mobile, or code...">
                </div>
            </div>

            <div class="col-6 col-md-3 col-xl-2">
                <label for="city" class="form-label small fw-semibold text-secondary mb-1">City</label>
                <select name="city" id="city" class="form-select form-select-sm">
                    <option value="">All Cities</option>
                    <?php $__currentLoopData = $cities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cityOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($cityOption); ?>" <?php if(($filters['city'] ?? '') === $cityOption): echo 'selected'; endif; ?>>
                            <?php echo e($cityOption); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="col-6 col-md-3 col-xl-2">
                <label for="gender" class="form-label small fw-semibold text-secondary mb-1">Gender</label>
                <select name="gender" id="gender" class="form-select form-select-sm">
                    <option value="">All Genders</option>
                    <?php $__currentLoopData = $genders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $genderOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($genderOption); ?>" <?php if(($filters['gender'] ?? '') === $genderOption): echo 'selected'; endif; ?>>
                            <?php echo e($genderOption); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="col-6 col-md-4 col-xl-2">
                <label for="skillsFilter" class="form-label small fw-semibold text-secondary mb-1">Skills</label>
                <select name="skills" id="skillsFilter" class="form-select form-select-sm">
                    <option value="">All Skills</option>
                    <?php $__currentLoopData = $skillsOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $skillOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($skillOption); ?>" <?php if(($filters['skills'] ?? '') === $skillOption): echo 'selected'; endif; ?>>
                            <?php echo e($skillOption); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="col-6 col-md-4 col-xl-2">
                <label for="status" class="form-label small fw-semibold text-secondary mb-1">Status</label>
                <select name="status" id="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $statusOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($statusOption); ?>" <?php if(($filters['status'] ?? '') === $statusOption): echo 'selected'; endif; ?>>
                            <?php echo e($statusOption); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="col-12 d-flex flex-wrap justify-content-between align-items-center gap-2 pt-2">
                <div class="d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-info text-dark btn-sm px-3 fw-bold">
                        <i class="fa-solid fa-sliders me-1"></i> Apply Filters
                    </button>
                    <a href="<?php echo e(route('volunteers.index')); ?>" class="btn btn-vk-glass btn-sm px-3">
                        <i class="fa-solid fa-rotate-left me-1"></i> Reset Filters
                    </a>
                </div>
                <div class="text-secondary small vk-mono">
                    MATCHES: <strong id="volunteerMatchCount" class="text-info"><?php echo e($volunteers->total()); ?></strong>
                </div>
            </div>
        </form>
    </div>

    <!-- Bulk Action Bar -->
    <div id="bulkActionBar" class="vk-bulk-bar p-3 mb-3 d-none">
        <form id="bulkActionForm" action="<?php echo e(route('volunteers.bulk')); ?>" method="POST" class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <?php echo csrf_field(); ?>
            <div id="bulkIdsInputs"></div>
            <div class="small text-white">
                <span id="selectedCountBadge" class="badge text-bg-info vk-mono me-1">0</span>
                volunteers selected
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <select id="bulkActionSelect" name="action" class="form-select form-select-sm" style="width: auto;" required>
                    <option value="">Choose bulk action...</option>
                    <option value="activate">Approve &amp; Activate</option>
                    <option value="deactivate">Set Inactive</option>
                    <option value="pending">Move to Pending</option>
                    <option value="export">Export Selected CSV</option>
                    <?php if(auth()->user()?->isSuperAdmin()): ?>
                        <option value="delete">Delete Selected</option>
                    <?php endif; ?>
                </select>
                <button type="submit" class="btn btn-vk-primary btn-sm px-3">Run Action</button>
            </div>
        </form>
    </div>

    <!-- Volunteers Table (AJAX updatable) -->
    <div id="volunteerTableContainer">
        <?php echo $__env->make('volunteers._table', ['volunteers' => $volunteers, 'filters' => $filters], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Volunteer-Keepup_7083\resources\views/volunteers/index.blade.php ENDPATH**/ ?>