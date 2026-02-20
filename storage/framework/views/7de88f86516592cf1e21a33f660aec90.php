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
            <?php echo e(html()->modelForm($data, 'PATCH', route('vehicle.update', $id))->attribute('enctype', 'multipart/form-data')->id('vehicle_form')->open()); ?>

        <?php else: ?>
            <?php echo e(html()->form('POST', route('vehicle.store'))->attribute('enctype', 'multipart/form-data')->id('vehicle_form')->open()); ?> 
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
                                    <?php echo e(html()->label(__('message.name').' <span class="text-danger">*</span>')->class('form-control-label')); ?>

                                    <?php echo e(html()->text('title', old('title'))->placeholder(__('message.name'))->class('form-control')); ?>

                                </div>

                                <div class="form-group col-md-4">
                                    <?php echo e(html()->label(__('message.vehicle_capacity').' <span class="text-danger">*</span>')->class('form-control-label')); ?>

                                    <?php echo e(html()->text('capacity', old('capacity'))->placeholder(__('message.vehicle_capacity'))->class('form-control')); ?>

                                </div>

                                <div class="form-group col-md-4">
                                    <?php echo e(html()->label(__('message.vehicle_size').' <span class="text-danger">*</span>')->class('form-control-label')); ?>

                                    <?php echo e(html()->text('size', old('size'))->placeholder(__('message.vehicle_size'))->class('form-control')); ?>

                                </div>

                                <div class="form-group col-md-4">
                                    <?php echo e(html()->label(__('message.description').' <span class="text-danger">*</span>')->class('form-control-label')); ?>

                                    <?php echo e(html()->text('description', old('description'))->placeholder(__('message.description'))->class('form-control')); ?>

                                </div>

                                <div class="form-group col-md-4">
                                    <?php echo e(html()->label(__('message.type').' <span class="text-danger">*</span>')->class('form-control-label')); ?>

                                    <?php echo e(html()->select('type', ['city_wise' => __('message.city_wise'), 'all' => __('message.all')], old('type'))
                                        ->class('form-control select2js')->required()); ?>

                                </div>

                                <div class="form-group col-md-4" id="cityField">
                                    <?php echo e(html()->label(__('message.city').' <span class="text-danger">*</span>')->class('form-control-label')); ?>

                                    <?php echo e(html()->select('city_ids[]', $selected_cities ?? [], $data->city_ids ?? old('city_ids'))
                                        ->class('select2js form-group city_ids')
                                        ->attribute('data-placeholder', __('message.city'))
                                        ->multiple()
                                        ->attribute('data-ajax--url', route('ajax-list', ['type' => 'city-list']))); ?>

                                </div>

                                <div class="form-group col-md-4">
                                    <?php echo e(html()->label(__('message.status').' <span class="text-danger">*</span>')->class('form-control-label')); ?>

                                    <?php echo e(html()->select('status', ['1' => __('message.enable'), '0' => __('message.disable')], old('status'))
                                        ->class('form-control select2js')); ?>

                                </div>

                                <div class="form-group col-md-4">
                                    <?php echo e(html()->label(__('message.base_price').' <span class="text-danger">*</span>')->class('form-control-label')); ?>

                                    <?php echo e(html()->number('price', old('price'))->attribute('step', 'any')->attribute('min', 0)->placeholder(__('message.base_price'))->class('form-control')); ?>

                                </div>
                                <div class="form-group col-md-4">
                                    <?php echo e(html()->label(__('message.min_km'))->class('form-control-label')); ?>

                                    <?php echo e(html()->number('min_km', old('min_km'))->attribute('step', 'any')->attribute('min', 0)->placeholder(__('message.min_km'))->class('form-control')); ?>

                                </div>
                                <div class="form-group col-md-4">
                                    <?php echo e(html()->label(__('message.per_km_charge'))->class('form-control-label')); ?>

                                    <?php echo e(html()->number('per_km_charge', old('per_km_charge'))->attribute('step', 'any')->attribute('min', 0)->placeholder(__('message.per_km_charge'))->class('form-control')); ?>

                                </div>

                                <div class="form-group col-md-4">
                                    <label class="form-control-label" for="image"><?php echo e(__('message.image')); ?></label>
                                    <div class="custom-file">
                                    <?php echo e(html()->file('vehicle_image')
                                        ->class('custom-file-input')
                                        ->id('vehicle_image')
                                        ->attribute('data--target', 'vehicle_image_preview')
                                        ->attribute('lang', 'en')
                                        ->accept('image/*')); ?>

                                        <label class="custom-file-label"><?php echo e(__('message.choose_file', ['file' => __('message.image')])); ?></label>
                                    </div>
                                    <span class="selected_file"></span>
                                </div>
                                <div class="col-md-2 mb-2">
                                    <?php if(isset($id) && getMediaFileExit($data, 'vehicle_image')): ?>
                                        <img id="vehicle_image_preview" src="<?php echo e(getSingleMedia($data, 'vehicle_image' ?? 'images/default.png')); ?>" alt="image" class="attachment-image mt-1 vehicle_image_preview">
                                    <?php else: ?>
                                        <img id="vehicle_image_preview" src="<?php echo e(asset('images/default.png')); ?>" alt="image" class="attachment-image mt-1 vehicle_image_preview">
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
                function toggleCityField() {
                    var typeValue = $('select[name="type"]').val();
                    if (typeValue =='all') {
                        $('#cityField').hide();
                        $('select[name="city_ids[]"]').empty();
                    } else {
                        $('#cityField').show();
                    }
                }
                toggleCityField();

                $('select[name="type"]').change(function () {
                    toggleCityField();
                });
                var isImageUploaded = <?php echo e(isset($id) && getMediaFileExit($data, 'vehicle_image') ? 'true' : 'false'); ?>;
                formValidation("#vehicle_form", {
                    title: { required: true },
                    capacity: { required: true },
                    size: { required: true },
                    description: { required: true },
                    type: { required: true },
                    'city_ids[]': { required: true },
                    status: { required: true },
                    price: { required: true },
                    vehicle_image: { required: !isImageUploaded },
                }, {
                    title: { required: "<?php echo e(__('message.please_enter_title')); ?>" },
                    capacity: { required: "<?php echo e(__('message.please_enter_capacity')); ?>" },
                    size: { required: "<?php echo e(__('message.please_enter_size')); ?>" },
                    description: { required: "<?php echo e(__('message.please_enter_description')); ?>" },
                    type: { required: "<?php echo e(__('message.please_select_type')); ?>" },
                    'city_ids[]': { required: "<?php echo e(__('message.please_select_city')); ?>" },
                    status: { required: "<?php echo e(__('message.please_select_status')); ?>" },
                    price: { required: "<?php echo e(__('message.please_enter_price')); ?>" },
                    vehicle_image: { required: "<?php echo e(__('message.please_image_select')); ?>" },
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
<?php /**PATH C:\flutter\src\UiTMToGo_laravel_COMPLETE_20251226_172824\UiTMToGo_laravel\resources\views/vehicle/form.blade.php ENDPATH**/ ?>