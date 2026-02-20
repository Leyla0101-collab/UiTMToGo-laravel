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
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-block card-stretch">
                    <div class="card-body p-0">
                        <div class="d-flex justify-content-between align-items-center p-3">
                            <h5 class="font-weight-bold"><?php echo e($pageTitle ?? __('message.list')); ?></h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-12 col-lg-12">
                                <ul class="nav flex-column nav-pills me-3 tabslink" id="tabs-text" role="tablist">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($page, ['profile_form', 'password-form'])): ?>
                                        <li class="nav-item">
                                            <a href="javascript:void(0)"
                                                data-href="<?php echo e(route('layout_page')); ?>?page=profile_form"
                                                data-target=".paste_here"
                                                class="nav-link <?php echo e($page == 'profile_form' ? 'active' : ''); ?>"
                                                data-toggle="tabajax" rel="tooltip"> <?php echo e(__('message.profile')); ?> </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="javascript:void(0)"
                                                data-href="<?php echo e(route('layout_page')); ?>?page=password_form"
                                                data-target=".paste_here"
                                                class="nav-link <?php echo e($page == 'password_form' ? 'active' : ''); ?>"
                                                data-toggle="tabajax" rel="tooltip"> <?php echo e(__('message.change_password')); ?>

                                            </a>
                                        </li>
                                    <?php else: ?>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|demo_admin')): ?>
                                        <li class="nav-item">
                                            <a href="javascript:void(0)"
                                                data-href="<?php echo e(route('layout_page')); ?>?page=general-setting"
                                                data-target=".paste_here"
                                                class="nav-link <?php echo e($page == 'general-setting' ? 'active' : ''); ?>"
                                                data-toggle="tabajax" rel="tooltip">
                                                <?php echo e(__('message.general_settings')); ?></a>
                                        </li>

                                        <li class="nav-item">
                                            <a href="javascript:void(0)"
                                                data-href="<?php echo e(route('layout_page')); ?>?page=mail-setting"
                                                data-target=".paste_here"
                                                class="nav-link <?php echo e($page == 'mail-setting' ? 'active' : ''); ?>"
                                                data-toggle="tabajax" rel="tooltip"> <?php echo e(__('message.mail_settings')); ?></a>
                                        </li>
                                        
                                        
                                        <li class="nav-item">
                                            <a href="javascript:void(0)"
                                                data-href="<?php echo e(route('layout_page')); ?>?page=notification-setting"
                                                data-target=".paste_here"
                                                class="nav-link <?php echo e($page == 'notification-setting' ? 'active' : ''); ?>"
                                                data-toggle="tabajax" rel="tooltip">
                                                <?php echo e(__('message.notification_settings')); ?></a>
                                        </li>
                                        
                                        
                                        <li class="nav-item">
                                            <a href="javascript:void(0)"
                                                data-href="<?php echo e(route('layout_page')); ?>?page=invoice-setting"
                                                data-target=".paste_here"
                                                class="nav-link <?php echo e($page == 'invoice-setting' ? 'active' : ''); ?>"
                                                data-toggle="tabajax" rel="tooltip">
                                                <?php echo e(__('message.invoice_settings')); ?></a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="javascript:void(0)"
                                                data-href="<?php echo e(route('layout_page')); ?>?page=order-setting"
                                                data-target=".paste_here"
                                                class="nav-link <?php echo e($page == 'order-setting' ? 'active' : ''); ?>"
                                                data-toggle="tabajax" rel="tooltip"> <?php echo e(__('message.order_settings')); ?></a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="javascript:void(0)"
                                                data-href="<?php echo e(route('layout_page')); ?>?page=register-setting"
                                                data-target=".paste_here"
                                                class="nav-link <?php echo e($page == 'register-setting' ? 'active' : ''); ?>"
                                                data-toggle="tabajax" rel="tooltip">
                                                <?php echo e(__('message.register_setting')); ?></a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="javascript:void(0)"
                                                data-href="<?php echo e(route('layout_page')); ?>?page=reference-setting"
                                                data-target=".paste_here"
                                                class="nav-link <?php echo e($page == 'reference-setting' ? 'active' : ''); ?>"
                                                data-toggle="tabajax" rel="tooltip">
                                                <?php echo e(__('message.reference_setting')); ?></a>
                                        </li>

                                        <li class="nav-item">
                                            <a href="javascript:void(0)"
                                                data-href="<?php echo e(route('layout_page')); ?>?page=ordermail-setting"
                                                data-target=".paste_here"
                                                class="nav-link <?php echo e($page == 'ordermail-setting' ? 'active' : ''); ?>"
                                                data-toggle="tabajax" rel="tooltip">
                                                <?php echo e(__('message.mail_template_setting')); ?></a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="javascript:void(0)"
                                                data-href="<?php echo e(route('layout_page')); ?>?page=database-backup"
                                                data-target=".paste_here"
                                                class="nav-link <?php echo e($page == 'database-backup' ? 'active' : ''); ?>"
                                                data-toggle="tabajax" rel="tooltip"> <?php echo e(__('message.database_backup')); ?></a>
                                        </li>


                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-9">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-12 col-lg-12">
                                <div class="tab-content" id="pills-tabContent-1">
                                    <div class="tab-pane active p-1">
                                        <div class="paste_here"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php $__env->startSection('bottom_script'); ?>
        <script>
            $(document).ready(function (event) {
                var $this = $('.nav-item').find('a.active');
                loadurl = "<?php echo e(route('layout_page')); ?>?page=<?php echo e($page); ?>";

                targ = $this.attr('data-target');

                id = this.id || '';

                $.post(loadurl, { '_token': $('meta[name=csrf-token]').attr('content') }, function (data) {
                    $(targ).html(data);
                });

                $this.tab('show');
                return false;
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
<?php endif; ?><?php /**PATH C:\flutter\src\UiTMToGo_laravel_COMPLETE_20251226_172824\UiTMToGo_laravel\resources\views/setting/index.blade.php ENDPATH**/ ?>