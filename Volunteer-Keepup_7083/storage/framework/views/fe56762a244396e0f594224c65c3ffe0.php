<?php $__env->startSection('title', 'Admin Users & Roles'); ?>
<?php $__env->startSection('page-title', 'Administrator Access Control'); ?>
<?php $__env->startSection('page-subtitle', 'Manage Super Admin and Field Coordinator accounts'); ?>

<?php $__env->startSection('content'); ?>
    <div class="row g-4">
        <div class="col-12 col-lg-4">
            <div class="vk-card p-4">
                <h2 class="h6 fw-bold text-white mb-3">
                    <i class="fa-solid fa-user-plus text-info me-2"></i>Create Admin Account
                </h2>
                <form action="<?php echo e(route('admin-users.store')); ?>" method="POST" autocomplete="off">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label for="admin_create_name" class="form-label small text-light">Full Name <span class="text-danger">*</span></label>
                        <input type="text" id="admin_create_name" name="name" value="<?php echo e(old('name')); ?>" class="form-control form-control-sm <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                        <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="mb-3">
                        <label for="admin_create_email" class="form-label small text-light">Email <span class="text-danger">*</span></label>
                        <input type="email" id="admin_create_email" name="email" value="<?php echo e(old('email')); ?>" autocomplete="off" class="form-control form-control-sm <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="mb-3">
                        <label for="admin_create_role" class="form-label small text-light">Role <span class="text-danger">*</span></label>
                        <select id="admin_create_role" name="role" class="form-select form-select-sm <?php $__errorArgs = ['role'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                            <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $roleOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($roleOption); ?>" <?php if(old('role') === $roleOption): echo 'selected'; endif; ?>><?php echo e($roleOption); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php $__errorArgs = ['role'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <div class="form-text text-secondary">Super Admins can delete records and manage accounts; Coordinators manage day-to-day operations.</div>
                    </div>
                    <div class="mb-3">
                        <label for="admin_create_password" class="form-label small text-light">Password (min 8 chars) <span class="text-danger">*</span></label>
                        <input type="password" id="admin_create_password" name="password" autocomplete="new-password" class="form-control form-control-sm <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                        <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="mb-3">
                        <label for="admin_create_password_confirmation" class="form-label small text-light">Confirm Password <span class="text-danger">*</span></label>
                        <input type="password" id="admin_create_password_confirmation" name="password_confirmation" autocomplete="new-password" class="form-control form-control-sm" required>
                    </div>
                    <button type="submit" class="btn btn-vk-primary btn-sm w-100">Create Administrator</button>
                </form>
            </div>
        </div>

        <div class="col-12 col-lg-8">
            <div class="vk-card overflow-hidden">
                <div class="p-3 p-lg-4 border-bottom border-secondary border-opacity-25">
                    <h2 class="h6 fw-bold text-white mb-0">Authorized Operators</h2>
                </div>
                <div class="table-responsive">
                    <table class="table vk-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Operator</th>
                                <th>Role</th>
                                <th>Activity</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $operator): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-semibold text-white small"><?php echo e($operator->name); ?></div>
                                        <div class="text-secondary vk-mono" style="font-size: 0.72rem;"><?php echo e($operator->email); ?></div>
                                    </td>
                                    <td>
                                        <span class="badge text-bg-<?php echo e($operator->isSuperAdmin() ? 'info text-dark' : 'secondary'); ?> vk-mono">
                                            <?php echo e($operator->role); ?>

                                        </span>
                                    </td>
                                    <td class="small text-secondary vk-mono">
                                        <?php echo e($operator->volunteers_count); ?> vols &bull; <?php echo e($operator->events_count); ?> events
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="btn-group btn-group-sm">
                                            <a href="<?php echo e(route('admin-users.edit', $operator)); ?>" class="btn btn-vk-glass" title="Edit">
                                                <i class="fa-solid fa-pen-to-square text-light"></i>
                                            </a>
                                            <?php if(auth()->id() !== $operator->id): ?>
                                                <button type="button"
                                                        class="btn btn-vk-glass"
                                                        title="Delete"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#deleteVolunteerModal"
                                                        data-delete-url="<?php echo e(route('admin-users.destroy', $operator)); ?>"
                                                        data-volunteer-name="<?php echo e($operator->name); ?>"
                                                        data-volunteer-code="<?php echo e($operator->role); ?>">
                                                    <i class="fa-solid fa-trash-can text-danger"></i>
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Volunteer-Keepup_7083\resources\views/admin_users/index.blade.php ENDPATH**/ ?>