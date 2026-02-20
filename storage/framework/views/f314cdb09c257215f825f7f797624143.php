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
        <?php $id = $id ?? null; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($id)): ?>
            <?php echo html()->modelForm($data, 'PATCH', route('country.update', $id))->id('country_form')->open(); ?>

        <?php else: ?>
            <?php echo html()->form('POST', route('country.store'))->id('country_form')->open(); ?>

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
                                <div class="form-group col-md-6">
                                    <?php echo html()->label(__('message.country'). ' <span class="text-danger">*</span>')->for('name')->class('form-control-label'); ?>

                                    <?php echo html()->select('name', collect($country)->pluck('countryNameEn', 'countryNameEn'))->class('form-control select2js')->required(); ?>

                                </div>

                                <div class="form-group col-md-6">
                                    <?php echo html()->label(__('message.distance_type'))->for('distance_type')->class('form-control-label'); ?>

                                    <?php echo html()->select('distance_type', ['km' => __('message.km'), 'miles' => __('message.miles')], old('distance_type'))->class('form-control select2js')->required(); ?>

                                </div>

                                <div class="form-group col-md-6">
                                    <?php echo html()->label(__('message.weight_type'))->for('weight_type')->class('form-control-label'); ?>

                                    <?php echo html()->select('weight_type', ['kg' => __('message.kg'), 'pound' => __('message.pound')], old('weight_type'))->class('form-control select2js')->required(); ?>

                                </div>

                                <div class="form-group col-md-6">
                                    <?php echo html()->label(__('message.status'))->for('status')->class('form-control-label'); ?>

                                    <?php echo html()->select('status', ['1' => __('message.enable'), '0' => __('message.disable')], old('status'))->class('form-control select2js')->required(); ?>

                                </div>
                            </div>
                            <hr>
                            <?php echo html()->submit($id ? __('message.update') : __('message.save'))->class('btn btn-md btn-primary float-right'); ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php echo html()->form()->close(); ?>

    </div>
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
<?php /**PATH /Users/syahrul/Downloads/UiTMtoGo/UiTMtoGo_laravel/resources/views/country/form.blade.php ENDPATH**/ ?>