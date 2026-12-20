<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Command Access - Volunteer Keepup</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="<?php echo e(asset('css/admin.css')); ?>" rel="stylesheet">
</head>
<body class="vk-auth-bg d-flex align-items-center justify-content-center p-3">
    <canvas id="vkAuthParticles" class="vk-auth-canvas" aria-hidden="true"></canvas>

    <div class="vk-orbit-stage" aria-hidden="true">
        <div class="vk-orbit-ring"></div>
        <div class="vk-orbit-ring vk-orbit-ring--inner"></div>
    </div>

    <div class="container vk-auth-container">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-10 col-md-8 col-lg-5">
                <div class="vk-card vk-auth-card border-0">
                    <div class="vk-auth-scanline" aria-hidden="true"></div>
                    <div class="p-4 p-md-5 position-relative">
                        <div class="text-center mb-4 vk-auth-stagger vk-auth-stagger--1">
                            <span class="vk-telemetry-pill mb-3">
                                <span class="vk-status-dot"></span>
                                <span>SECURE ADMIN GATEWAY &bull; IST</span>
                            </span>
                            <div class="mb-3">
                                <span class="vk-emblem-wrap">
                                    <span class="vk-emblem-halo" aria-hidden="true"></span>
                                    <span class="vk-brand-icon" style="width: 58px; height: 58px; font-size: 1.5rem;">
                                        <i class="fa-solid fa-hands-holding-child"></i>
                                    </span>
                                </span>
                            </div>
                            <h1 class="h4 fw-bold text-white mb-1">Volunteer Keepup</h1>
                            <p class="text-secondary small mb-0">Authenticate to access the volunteer operations console</p>
                        </div>

                        <?php if(session('success')): ?>
                            <div class="alert alert-success alert-dismissible fade show small py-2" role="alert">
                                <i class="fa-solid fa-circle-check me-1"></i> <?php echo e(session('success')); ?>

                                <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <?php if($errors->any()): ?>
                            <div class="alert alert-danger small py-2" role="alert">
                                <i class="fa-solid fa-circle-exclamation me-1"></i>
                                <?php echo e($errors->first()); ?>

                            </div>
                        <?php endif; ?>

                        <form id="vkLoginForm" action="<?php echo e(route('login.attempt')); ?>" method="POST" novalidate>
                            <?php echo csrf_field(); ?>

                            <div class="mb-3 vk-auth-stagger vk-auth-stagger--2">
                                <label for="email" class="form-label fw-semibold small text-light">Administrator Email</label>
                                <div class="input-group">
                                    <span class="input-group-text text-info">
                                        <i class="fa-solid fa-envelope"></i>
                                    </span>
                                    <input type="email"
                                           id="email"
                                           name="email"
                                           value="<?php echo e(old('email')); ?>"
                                           class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                           placeholder="khushibhalodiya01@gmail.com"
                                           required
                                           autofocus>
                                </div>
                            </div>

                            <div class="mb-3 vk-auth-stagger vk-auth-stagger--3">
                                <label for="password" class="form-label fw-semibold small text-light">Access Key / Password</label>
                                <div class="input-group">
                                    <span class="input-group-text text-info">
                                        <i class="fa-solid fa-lock"></i>
                                    </span>
                                    <input type="password"
                                           id="password"
                                           name="password"
                                           class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                           placeholder="Enter your password"
                                           required>
                                    <button class="btn btn-vk-glass" type="button" id="togglePassword" aria-label="Toggle password visibility">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4 vk-auth-stagger vk-auth-stagger--3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="1" id="remember" name="remember" <?php echo e(old('remember') ? 'checked' : ''); ?>>
                                    <label class="form-check-label small text-secondary" for="remember">
                                        Keep session persistent
                                    </label>
                                </div>
                            </div>

                            <button id="vkLoginSubmitBtn" type="submit" class="btn btn-vk-primary w-100 py-2 vk-auth-stagger vk-auth-stagger--4">
                                <i class="fa-solid fa-right-to-bracket me-2"></i>Initialize Session
                            </button>
                        </form>

                        <div class="mt-4 pt-3 border-top border-secondary border-opacity-25 text-center vk-auth-stagger vk-auth-stagger--4">
                            <div class="small text-secondary vk-mono mb-2" style="font-size: 0.74rem;">
                                <i class="fa-solid fa-shield-halved me-1 text-info"></i>
                                Authorized Administrator Access &bull; Session Protected
                            </div>
                            <a href="<?php echo e(route('apply.create')); ?>" class="small text-info text-decoration-none">
                                <i class="fa-solid fa-hand-holding-heart me-1"></i>Want to volunteer? Apply online &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo e(asset('js/admin.js')); ?>"></script>
</body>
</html>
<?php /**PATH D:\laragon\www\Volunteer-Keepup_7083\resources\views/auth/login.blade.php ENDPATH**/ ?>