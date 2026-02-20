<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" dir="<?php echo e(mighty_language_direction()); ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e(config('app.name', 'Laravel')); ?></title>
    <link rel="icon" type="image/x-icon" href="<?php echo e(getSingleMedia(appSettingData('get'), 'site_favicon', null)); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend-website/assets/css/style.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('vendor/@fortawesome/fontawesome-free/css/all.min.css')); ?>" />
    <link href="<?php echo e(asset('frontend-website/assets/css/bootstrap.min.css')); ?>" rel="stylesheet">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(mighty_language_direction() == 'rtl'): ?>
        <link rel="stylesheet" href="<?php echo e(asset('css/rtl.css')); ?>">
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <style>
        :root {
            --site-color:
                <?php echo e($themeColor); ?>

            ;
        }
    </style>
</head>

<body>

    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-5 col-md-8 mx-auto">
                <div class="card shadow-lg my-5" style="border: 2px solid #00a3d7; border-radius: 15px;">
                    <div class="card-body p-4">
                        <div class="text-center my-4">
                            <img src="<?php echo e(asset('images/app_logo.png')); ?>" class="img-fluid" alt="logo"
                                style="max-height: 180px;">
                        </div>
                        <div class="mb-3 px-3">
                            <h2><?php echo e(__('message.login')); ?></h2>
                            <p class="mb-1 mt-3"><?php echo e(__('message.welcome_to')); ?>

                                <?php echo e(SettingData('app_content', 'app_name')); ?><span> 🛵</span>
                            </p>
                            <p class="admin-p"><?php echo e(__('message.Please_enter_your_login_credentials')); ?></p>
                            <!-- Session Status -->
                            <?php if (isset($component)) { $__componentOriginal7c1bf3a9346f208f66ee83b06b607fb5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7c1bf3a9346f208f66ee83b06b607fb5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.auth-session-status','data' => ['class' => 'mb-4','status' => session('status')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('auth-session-status'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'mb-4','status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(session('status'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7c1bf3a9346f208f66ee83b06b607fb5)): ?>
<?php $attributes = $__attributesOriginal7c1bf3a9346f208f66ee83b06b607fb5; ?>
<?php unset($__attributesOriginal7c1bf3a9346f208f66ee83b06b607fb5); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7c1bf3a9346f208f66ee83b06b607fb5)): ?>
<?php $component = $__componentOriginal7c1bf3a9346f208f66ee83b06b607fb5; ?>
<?php unset($__componentOriginal7c1bf3a9346f208f66ee83b06b607fb5); ?>
<?php endif; ?>

                            <!-- Validation Errors -->
                            <?php if (isset($component)) { $__componentOriginal0ff1ee8966084a5d418f848c5e125b44 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0ff1ee8966084a5d418f848c5e125b44 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.auth-validation-errors','data' => ['class' => 'mb-4','errors' => $errors]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('auth-validation-errors'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'mb-4','errors' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal0ff1ee8966084a5d418f848c5e125b44)): ?>
<?php $attributes = $__attributesOriginal0ff1ee8966084a5d418f848c5e125b44; ?>
<?php unset($__attributesOriginal0ff1ee8966084a5d418f848c5e125b44); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal0ff1ee8966084a5d418f848c5e125b44)): ?>
<?php $component = $__componentOriginal0ff1ee8966084a5d418f848c5e125b44; ?>
<?php unset($__componentOriginal0ff1ee8966084a5d418f848c5e125b44); ?>
<?php endif; ?>
                        </div>
                        <div class="offset-lg-2 offset-md-1 offset-sm-2 mt-5">
                            <form method="POST" action="<?php echo e(route('login')); ?>" data-toggle="validator">
                                <input type="hidden" name="admin_login" value="admin_login">
                                <?php echo e(csrf_field()); ?>

                                <div class="mb-3 row">
                                    <label for="exampleInputEmail1"
                                        class="col-form-label admin-email-label"><?php echo e(__('message.email')); ?></label>
                                    <div class="col">
                                        <input type="email" class="form-control adminlogin-form" id="exampleInputEmail1"
                                            aria-describedby="emailHelp" name="email" value="<?php echo e(old('email')); ?>"
                                            placeholder="admin@example.com" required autofocus>
                                    </div>
                                </div>
                                <div class="mb-1 row">
                                    <label for="exampleInputPassword1"
                                        class="col-form-label admin-pwd-label"><?php echo e(__('message.password')); ?></label>
                                    <div class="col password-container">
                                        <input type="password" name="password" placeholder="********" required
                                            autocomplete="current-password"
                                            class="form-control password  admin-pwd-input" id="exampleInputPassword1">
                                        <i class="toggle-password fas fa-eye-slash forgot-togglePassword"></i>
                                    </div>
                                </div>
                                <div class="mb-3 row forgot-link-row">
                                    <div class="col offset-2 d-flex justify-content-end">
                                        <a href="<?php echo e(route('auth.recover-password')); ?>" data-bs-toggle="modal"
                                            data-bs-target="#forgotModal"
                                            class="text-decoration-none forgot-link"><?php echo e(__('message.forgot_password')); ?></a>
                                    </div>
                                </div>
                                <div class="mb-3 row admin-login-row">
                                    <div class="col offset-2 d-flex justify-content-end mt-4">
                                        <button type="submit"
                                            class="btn text-white fw-bold admin-login-btn"><?php echo e(__('message.login')); ?></button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div> <!-- End card-body -->
            </div> <!-- End card -->
        </div>
    </div>

    <!-- START FORGOT PASSWORD MODAL -->
    <div class="modal fade " id="forgotModal" tabindex="-1" aria-labelledby="forgotModalModalLabel" aria-hidden="true"
        data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content forgotModal-modalcontent">
                <div class="modal-header border-bottom-0">
                    <div>
                        <h5 class="modal-title mb-0 fw-bold forgot-pwd-h5" id="forgotModalModalLabel">
                            <?php echo e(__('message.forgot_password')); ?>

                        </h5>
                        <p class="mt-2 mb-0 forgot-pwd-p">
                            <?php echo e(__('message.reset_your_password_and_regain_access_with_ease')); ?>

                        </p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body forgotModal-modalbody">
                    <form method="POST" action="<?php echo e(route('password.email')); ?>">
                        <?php echo e(csrf_field()); ?>

                        <div class="mb-3">
                            <label for="email"
                                class="col-form-label forgot-email-label"><?php echo e(__('message.email')); ?></label>
                            <input type="email" name="email" class="form-control forgotModal-form" id="email">
                        </div>
                        <div class="row justify-content-end">
                            <div class="col-auto">
                                <button class="btn mt-2 forgot-cancle-btn" data-bs-dismiss="modal"
                                    aria-label="Close"><?php echo e(__('message.cancel')); ?></button>
                            </div>
                            <div class="col-auto admin-forgot-btn">
                                <button type="submit"
                                    class="btn text-white mt-2 fw-bold forgot-submit-btn"><?php echo e(__('message.submit')); ?></button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
    <!-- END FORGOT PASSWORD MODAL -->

    <script src="<?php echo e(asset('frontend-website/assets/js/jquery.min.js')); ?>"></script>
    <script src="<?php echo e(asset('frontend-website/assets/js/popper.min.js')); ?>"></script>
    <script src="<?php echo e(asset('frontend-website/assets/js/bootstrap.min.js')); ?>"></script>

    <script>
        const togglePasswords = document.querySelectorAll('.forgot-togglePassword');
        const passwords = document.querySelectorAll('.password');

        togglePasswords.forEach((toggle, index) => {
            toggle.addEventListener('click', function () {
                const type = passwords[index].getAttribute('type') === 'password' ? 'text' : 'password';
                passwords[index].setAttribute('type', type);

                this.classList.toggle('fa-eye-slash');
                this.classList.toggle('fa-eye');
            });
        });
    </script>
</body>

</html><?php /**PATH C:\Users\norla\Downloads\UiTMToGo_laravel_COMPLETE_20251226_172824\UiTMToGo_laravel\resources\views/frontend-website/admin/login.blade.php ENDPATH**/ ?>