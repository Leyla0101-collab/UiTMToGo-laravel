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
            <?php echo e(html()->modelForm($data, 'PATCH', route('city.update', $id))->attribute('id', 'city_form')->open()); ?>

        <?php else: ?>
            <?php echo e(html()->form('POST', route('city.store'))->attribute('id', 'city_form')->open()); ?> 
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title">
                            <h4 class="card-title"><?php echo e($pageTitle); ?></h4>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="new-user-info">
                            <div class="row">

                                <div class="form-group col-md-4">
                                    <?php echo e(html()->label(__('message.name') . ' <span class="text-danger">*</span>', 'name')->class('form-control-label')); ?>

                                    <?php echo e(html()->text('name', old('name'))->class('form-control')->placeholder(__('message.name'))); ?>

                                </div>

                                <div class="form-group col-md-4">
                                    <?php echo e(html()->label(__('message.country') . ' <span class="text-danger">*</span>', 'country_id')->class('form-control-label')); ?>

                                    <?php echo e(html()->select('country_id', isset($data) ? [optional($data->country)->id => optional($data->country)->name] : [], old('country_id'))
                                        ->class('select2js form-group country_id')
                                        ->attribute('data-placeholder', __('message.country'))
                                        ->attribute('data-ajax--url', route('ajax-list', ['type' => 'country-list']))); ?>

                                </div>

                                <div class="form-group col-md-4">
                                    <?php echo e(html()->label(__('message.fixed_charges') . ' <span class="text-danger">*</span>', 'fixed_charges')->class('form-control-label')); ?>

                                    <?php echo e(html()->number('fixed_charges', old('fixed_charges'))->class('form-control')->attribute('step', 'any')->attribute('min', 0)->placeholder(__('message.fixed_charges'))); ?>

                                </div>

                                <div class="form-group col-md-4">
                                    <?php echo e(html()->label(__('message.cancel_charges') . ' <span class="text-danger">*</span>', 'cancel_charges')->class('form-control-label')); ?>

                                    <?php echo e(html()->number('cancel_charges', old('cancel_charges'))->class('form-control')->attribute('step', 'any')->attribute('min', 0)->placeholder(__('message.cancel_charges'))); ?>

                                </div>

                                <div class="form-group col-md-4">
                                    <?php echo e(html()->label(__('message.min_distance') . ' <span class="text-danger">*</span>', 'min_distance')->class('form-control-label')); ?>

                                    <?php echo e(html()->number('min_distance', old('min_distance'))->class('form-control')->attribute('step', 'any')->attribute('min', 0)->placeholder(__('message.min_distance'))); ?>

                                </div>

                                <div class="form-group col-md-4">
                                    <?php echo e(html()->label(__('message.min_weight') . ' <span class="text-danger">*</span>', 'min_weight')->class('form-control-label')); ?>

                                    <?php echo e(html()->number('min_weight', old('min_weight'))->class('form-control')->attribute('step', 'any')->attribute('min', 0)->placeholder(__('message.min_weight'))); ?>

                                </div>

                                <div class="form-group col-md-4">
                                    <?php echo e(html()->label(__('message.per_distance_charges') . ' <span class="text-danger">*</span>', 'per_distance_charges')->class('form-control-label')); ?>

                                    <?php echo e(html()->number('per_distance_charges', old('per_distance_charges'))->class('form-control')->attribute('step', 'any')->attribute('min', 0)->placeholder(__('message.per_distance_charges'))); ?>

                                </div>

                                <div class="form-group col-md-4">
                                    <?php echo e(html()->label(__('message.per_weight_charges') . ' <span class="text-danger">*</span>', 'per_weight_charges')->class('form-control-label')); ?>

                                    <?php echo e(html()->number('per_weight_charges', old('per_weight_charges'))->class('form-control')->attribute('step', 'any')->attribute('min', 0)->placeholder(__('message.per_weight_charges'))); ?>

                                </div>

                                <div class="form-group col-md-4">
                                    <?php echo e(html()->label(__('message.commission_type'), 'commission_type')->class('form-control-label')); ?>

                                    <?php echo e(html()->select('commission_type', ['fixed' => __('message.fixed'), 'percentage' => __('message.percentage')], old('commission_type'))
                                        ->class('form-control select2js')); ?>

                                </div>

                                <div class="form-group col-md-4">
                                    <?php echo e(html()->label(__('message.admin_commission') . ' <span class="text-danger">*</span>', 'admin_commission')->class('form-control-label')); ?>

                                    <?php echo e(html()->number('admin_commission', old('admin_commission'))->class('form-control')->attribute('step', 'any')->attribute('min', 0)->placeholder(__('message.admin_commission'))); ?>

                                </div>

                                <div class="form-group col-md-4">
                                    <?php echo e(html()->label(__('message.status'), 'status')->class('form-control-label')); ?>

                                    <?php echo e(html()->select('status', ['1' => __('message.enable'), '0' => __('message.disable')], old('status'))
                                        ->class('form-control select2js')); ?>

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
            $(document).ready(function(){
                formValidation("#city_form", {
                    name: { required: true },
                    country_id: { required: true },
                    fixed_charges: { required: true },
                    cancel_charges: { required: true },
                    min_distance: { required: true },
                    min_weight: { required: true },
                    per_distance_charges: { required: true },
                    per_weight_charges: { required: true },
                    admin_commission: { required: true },
                }, {
                    name: { required: "<?php echo e(__('message.please_enter_name')); ?>." },
                    country_id: { required: "<?php echo e(__('message.please_select_country')); ?>" },
                    fixed_charges: { required: "<?php echo e(__('message.please_enter_fixed_charges')); ?>" },
                    cancel_charges: { required: "<?php echo e(__('message.please_enter_cancel_charges')); ?>" },
                    min_distance: { required: "<?php echo e(__('message.please_enter_min_distance')); ?>" },
                    min_weight: { required: "<?php echo e(__('message.please_enter_min_weight')); ?>" },
                    per_distance_charges: { required: "<?php echo e(__('message.please_enter_per_distance_charges')); ?>" },
                    per_weight_charges: { required: "<?php echo e(__('message.please_enter_per_weight_charges')); ?>" },
                    admin_commission: { required: "<?php echo e(__('message.please_enter_admin_commission')); ?>" },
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
<?php /**PATH /Users/syahrul/Downloads/UiTMtoGo/UiTMtoGo_laravel/resources/views/city/form.blade.php ENDPATH**/ ?>