<?php if (isset($component)) { $__componentOriginal09258b082cb7feea5c3a304d0211a36c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal09258b082cb7feea5c3a304d0211a36c = $attributes; } ?>
<?php $component = App\View\Components\MasterLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
            <?php echo e(html()->modelForm($data, 'PATCH', route('marketplace.categories.update', $id))->attribute('id', 'category_form')->open()); ?>

        <?php else: ?>
            <?php echo e(html()->form('POST', route('marketplace.categories.store'))->attribute('id', 'category_form')->open()); ?> 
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
                                    <?php echo e(html()->label('Name <span class="text-danger">*</span>', 'name')->class('form-control-label')); ?>

                                    <?php echo e(html()->text('name', old('name'))->class('form-control')->placeholder('Category Name')); ?>

                                </div>

                                <div class="form-group col-md-6">
                                    <?php echo e(html()->label('Slug', 'slug')->class('form-control-label')); ?>

                                    <?php echo e(html()->text('slug', old('slug'))->class('form-control')->placeholder('Leave empty to auto-generate')); ?>

                                </div>

                                <div class="form-group col-md-6">
                                    <?php echo e(html()->label('Icon (Emoji)', 'icon')->class('form-control-label')); ?>

                                    <?php echo e(html()->text('icon', old('icon'))->class('form-control')->placeholder('📦')); ?>

                                </div>

                                <div class="form-group col-md-6">
                                    <?php echo e(html()->label('Display Order', 'display_order')->class('form-control-label')); ?>

                                    <?php echo e(html()->number('display_order', old('display_order', 0))->class('form-control')); ?>

                                </div>

                                <div class="form-group col-md-12">
                                    <?php echo e(html()->label('Description', 'description')->class('form-control-label')); ?>

                                    <?php echo e(html()->textarea('description', old('description'))->class('form-control')->rows(3)); ?>

                                </div>

                                <div class="form-group col-md-12">
                                    <div class="custom-control custom-switch">
                                        <?php echo e(html()->checkbox('status', old('status', 1), 1)->class('custom-control-input')->id('status')); ?>

                                        <label class="custom-control-label" for="status">Active</label>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <?php echo e(html()->submit(isset($id) ? 'Update' : 'Create')->class('btn btn-md btn-primary float-right')); ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php echo e(html()->form()->close()); ?>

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
<?php /**PATH C:\flutter\src\UiTMToGo_laravel_COMPLETE_20251226_172824\UiTMToGo_laravel\resources\views/marketplace/categories/form.blade.php ENDPATH**/ ?>