<?php $__env->startSection('title', 'Edit Admin Account'); ?>
<?php $__env->startSection('page-title', 'Edit Administrator'); ?>
<?php $__env->startSection('page-subtitle', $adminUser->email); ?>

<?php $__env->startSection('content'); ?>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <a href="<?php echo e(route('admin-users.index')); ?>" class="btn btn-vk-glass btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Admin Users
        </a>
        <?php if(auth()->id() !== $adminUser->id): ?>
            <button type="button"
                    class="btn btn-outline-danger btn-sm px-3"
                    data-bs-toggle="modal"
                    data-bs-target="#deleteVolunteerModal"
                    data-delete-url="<?php echo e(route('admin-users.destroy', $adminUser)); ?>"
                    data-volunteer-name="<?php echo e($adminUser->name); ?>"
                    data-volunteer-code="<?php echo e($adminUser->role); ?>">
                <i class="fa-solid fa-trash-can me-1"></i> Delete Account
            </button>
        <?php endif; ?>
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-lg-6">
            <div class="vk-card p-4">
                <form action="<?php echo e(route('admin-users.update', $adminUser)); ?>" method="POST" autocomplete="off">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <div class="mb-3">
                        <label for="admin_edit_name" class="form-label small text-light">Full Name <span class="text-danger">*</span></label>
                        <input type="text" id="admin_edit_name" name="name" value="<?php echo e(old('name', $adminUser->name)); ?>" class="form-control <?php $__errorArgs = ['name'];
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
                        <label for="admin_edit_email" class="form-label small text-light">Email <span class="text-danger">*</span></label>
                        <input type="email" id="admin_edit_email" name="email" value="<?php echo e(old('email', $adminUser->email)); ?>" autocomplete="off" class="form-control <?php $__errorArgs = ['email'];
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
                        <label for="admin_edit_role" class="form-label small text-light">Role <span class="text-danger">*</span></label>
                        <select id="admin_edit_role" name="role" class="form-select <?php $__errorArgs = ['role'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                            <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $roleOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($roleOption); ?>" <?php if(old('role', $adminUser->role) === $roleOption): echo 'selected'; endif; ?>><?php echo e($roleOption); ?></option>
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
                    </div>
                    <div class="mb-3">
                        <label for="admin_edit_password" class="form-label small text-light">New Password (leave blank to keep current)</label>
                        <input type="password" id="admin_edit_password" name="password" value="" autocomplete="new-password" class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="mb-4">
                        <label for="admin_edit_password_confirmation" class="form-label small text-light">Confirm New Password</label>
                        <input type="password" id="admin_edit_password_confirmation" name="password_confirmation" value="" autocomplete="new-password" class="form-control">
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="<?php echo e(route('admin-users.index')); ?>" class="btn btn-vk-glass">Cancel</a>
                        <button type="submit" class="btn btn-vk-primary px-4">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Volunteer-Keepup_7083\resources\views/admin_users/edit.blade.php ENDPATH**/ ?>