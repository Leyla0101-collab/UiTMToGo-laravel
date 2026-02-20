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
            <?php echo html()->form('POST' ,route('deliverymandocument.store'))->attribute('enctype', 'multipart/form-data')->id('deliverymandocument_form')->open(); ?>

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title">
                            <h4 class="card-title"><?php echo e($pageTitle); ?></h4>
                        </div>
                        <div class="card-action">
                            <a href="<?php echo e(route('deliverymandocument.index')); ?> " class="btn btn-sm btn-primary" role="button"><?php echo e(__('message.back')); ?></a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="new-user-info">
                            <div class="row">
                                <div class="form-group col-md-4">
                                    <?php echo html()->label(__('message.deliverymandocument', ['select' => __('message.deliverymandocument')]) . ' <span class="text-danger">*</span>')
                                        ->class('form-control-label')
                                        ->for('delivery_man_id'); ?>

                                
                                    <?php echo html()->select('delivery_man_id', isset($data->delivery_man) ? [$data->delivery_man->id => $data->delivery_man->name] : [], old('delivery_man_id'))
                                        ->class('form-control select2js deliverymandocument')
                                        ->required()
                                        ->attribute('data-placeholder', __('message.select_name', ['select' => __('message.deliverymandocument')]))
                                        ->attribute('data-ajax--url', route('ajax-list', ['type' => 'deliveryman_name'])); ?>

                                </div>
                                
                                <div class="form-group col-md-4">
                                    <?php echo html()->label(__('message.document', ['select' => __('message.document')]) . ' <span class="text-danger">*</span>')
                                    ->class('form-control-label')
                                    ->for('document_id'); ?>

                                
                                    <?php echo html()->select('document_id', isset($data->document) ? [$data->document->id => $data->document->name] : [], old('document_id'))
                                        ->class('form-control select2js document')
                                        ->required()
                                        ->attribute('data-placeholder', __('message.select_name', ['select' => __('message.document')]))
                                        ->attribute('data-ajax--url', route('ajax-list', ['type' => 'document_name'])); ?>

                                </div>
                                
                                <div class="form-group col-md-4">
                                    <label class="form-control-label" for="image"><?php echo e(__('message.document')); ?> </label>
                                    <div class="custom-file">
                                        <input class="custom-file-input" type="file" name="delivery_man_document" accept="image/*">
                                        <label class="custom-file-label"><?php echo e(__('message.choose_file',['file' =>  __('message.image') ])); ?></label>
                                    </div>
                                </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($id) && getMediaFileExit($data, 'delivery_man_document')): ?>
                                    <div class="col-md-2 mb-2 position-relative">
                                        <img id="delivery_man_document_preview" src="<?php echo e(getSingleMedia($data,'delivery_man_document')); ?>" alt="delivery_man_document-image" class="avatar-100 mt-1">
                                        <a class="text-danger remove-file" href="<?php echo e(route('remove.file', ['id' => $data->id, 'type' => 'delivery_man_document'])); ?>"
                                            data--submit='confirm_form'
                                            data--confirmation='true'
                                            data--ajax='true'
                                            data-toggle='tooltip'
                                            title='<?php echo e(__("message.remove_file_title" , ["name" =>  __("message.image") ])); ?>'
                                            data-title='<?php echo e(__("message.remove_file_title" , ["name" =>  __("message.image") ])); ?>'
                                            data-message='<?php echo e(__("message.remove_file_msg")); ?>'
                                            >
                                            <i class="ri-close-circle-line"></i>
                                        </a>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>                                                                                       
                            </div>
                            <hr>
                            <?php echo html()->submit(isset($id) ? __('message.update') : __('message.save'))->class('btn btn-md btn-primary float-right'); ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php echo html()->form()->close(); ?>

    </div>
    <?php $__env->startSection('bottom_script'); ?>
        <script>

            $(document).ready(function(){
                formValidation("#deliverymandocument_form", {
                    delivery_man_id: { required: true },
                    document_id: { required: true },
                    delivery_man_document: { required: true },
                }, {
                    delivery_man_id: { required: "<?php echo e(__('message.please_select_deliveryman')); ?>" },
                    document_id: { required: "<?php echo e(__('message.please_select_document')); ?>" },
                    delivery_man_document: { required: "<?php echo e(__('message.please_select_document_image')); ?>" },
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
<?php /**PATH C:\flutter\src\UiTMToGo_laravel_COMPLETE_20251226_172824\UiTMToGo_laravel\resources\views/deliverymandocument/form.blade.php ENDPATH**/ ?>