<?php if (isset($component)) { $__componentOriginal09258b082cb7feea5c3a304d0211a36c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal09258b082cb7feea5c3a304d0211a36c = $attributes; } ?>
<?php $component = App\View\Components\MasterLayout::resolve(['assets' => $assets ?? []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('master-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\MasterLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div>
        <?php $id = $id ?? null;?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($id)): ?>
            <?php echo e(html()->modelForm($data, 'PATCH', route('deliveryman.update', $id))->id('deliveryman_form')->open()); ?>

        <?php else: ?>
            <?php echo e(html()->form('POST', route('deliveryman.store'))->id('deliveryman_form')->open()); ?> 
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title">
                            <h4 class="card-title"><?php echo e($pageTitle); ?></h4>
                        </div>
                        <div class="card-action">
                            <a href="<?php echo e(route('deliveryman.index')); ?> " class="btn btn-sm btn-primary" role="button"><?php echo e(__('message.back')); ?></a>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="new-user-info">
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <?php echo e(html()->label(__('message.name').' <span class="text-danger">*</span>', 'name')->class('form-control-label')); ?>

                                    <?php echo e(html()->text('name', old('name'))
                                        ->placeholder(__('message.name'))
                                        ->class('form-control')
                                        ->required()); ?>

                                </div>

                                <?php
                                    $readonly = isset($id) ? 'readonly' : '';
                                ?>
                                <div class="form-group col-md-6">
                                    <?php echo e(html()->label(__('message.email').' <span class="text-danger">*</span>', 'email')->class('form-control-label')); ?>

                                    <?php echo e(html()->text('email', isset($id) ? optional($data)->email : old('email'))
                                        ->placeholder(__('message.email'))
                                        ->class('form-control')
                                        ->required()
                                        ->when(isset($id), function($field) {
                                            return $field->attribute('readonly', 'readonly');
                                        })); ?>

                                </div>

                                <div class="form-group col-md-6">
                                    <?php echo e(html()->label(__('message.username').' <span class="text-danger">*</span>', 'username')->class('form-control-label')); ?>

                                    <?php echo e(html()->text('username', isset($id) ? optional($data)->username : old('username'))
                                        ->placeholder(__('message.username'))
                                        ->class('form-control')
                                        ->required()
                                        ->when(isset($id), function($field) {
                                            return $field->attribute('readonly', 'readonly');
                                        })); ?>

                                </div>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!isset($id)): ?>
                                <div class="form-group col-md-6">
                                    <?php echo e(html()->label(__('message.password').' <span class="text-danger">*</span>', 'password')
                                        ->class('form-control-label')); ?>

                                    <div class="input-group">
                                        <?php echo e(html()->password('password')
                                            ->class('form-control')
                                            ->placeholder(__('message.password'))
                                            ->id('password')); ?>

                                        <div class="input-group-append">
                                            <span class="input-group-text hide-show-password" style="cursor: pointer;">
                                                <i class="fas fa-eye-slash"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <div class="form-group col-md-6">
                                    <?php echo e(html()->label(__('message.contact_number').' <span class="text-danger">*</span>', 'contact_number')->class('form-control-label')); ?>

                                    <?php echo e(html()->text('contact_number', isset($id) ? optional($data)->contact_number : old('contact_number'))
                                        ->placeholder(__('message.contact_number'))
                                        ->class('form-control')
                                        ->id('phone')
                                        ->when(isset($id), function($field) {
                                            return $field->attribute('readonly', 'readonly');
                                        })); ?>

                                </div>
                            </div>
                            <hr>
                            <?php echo e(html()->submit(isset($id) ? __('message.update') : __('message.save'))->class('btn btn-md btn-primary float-right')); ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php echo e(html()->form()->close()); ?>

    </div>
    <?php $__env->startSection('bottom_script'); ?>
        <script>
            $(document).ready(function() {
                $('.hide-show-password').on('click', function() {
                    var passwordInput = $('#password');
                    var eyeIcon = $('.hide-show-password i');

                    var passwordFieldType = passwordInput.attr('type');
                    if (passwordFieldType === 'password') {
                        passwordInput.attr('type', 'text');
                        eyeIcon.removeClass('fa-eye-slash').addClass('fa-eye');
                    } else {
                        passwordInput.attr('type', 'password');
                        eyeIcon.removeClass('fa-eye').addClass('fa-eye-slash');
                    }
                });

                formValidation("#deliveryman_form", {
                    name: { required: true },
                    email: { required: true },
                    username: { required: true },
                    password: { required: true },
                }, {
                    name: { required: "<?php echo e(__('message.please_enter_name')); ?>"},
                    email: { required: "<?php echo e(__('message.please_enter_email')); ?>" },
                    username: { required: "<?php echo e(__('message.please_enter_username')); ?>" },
                    password: { required: "<?php echo e(__('message.please_enter_password')); ?>" },
                    contact_number: { required: "<?php echo e(__('message.please_enter_contact_number')); ?>" },
                });
            });
        </script>
    <?php $__env->stopSection(); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal09258b082cb7feea5c3a304d0211a36c)): ?>
<?php $attributes = $__attributesOriginal09258b082cb7feea5c3a304d0211a36c; ?>
<?php unset($__attributesOriginal09258b082cb7feea5c3a304d0211a36c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal09258b082cb7feea5c3a304d0211a36c)): ?>
<?php $component = $__componentOriginal09258b082cb7feea5c3a304d0211a36c; ?>
<?php unset($__componentOriginal09258b082cb7feea5c3a304d0211a36c); ?>
<?php endif; ?>
<?php /**PATH /Users/syahrul/Downloads/UiTMtoGo/UiTMtoGo_laravel/resources/views/deliveryman/form.blade.php ENDPATH**/ ?>