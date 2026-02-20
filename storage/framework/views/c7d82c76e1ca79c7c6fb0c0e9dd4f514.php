
<?php $id = $id ?? null;?>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($id)): ?>
    <?php echo e(html()->modelForm($data, 'PATCH', route('couriercompanies.update', $id))->id('courier_companies_form')->open()); ?>

<?php else: ?>
    <?php echo e(html()->form('POST', route('couriercompanies.store'))->id('courier_companies_form')->open()); ?> 
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<div class="modal-dialog" role="document">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel"><?php echo e(__($pageTitle)); ?></h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <div class="form-group col-md-12">
                <?php echo e(html()->label(__('message.name').' <span class="text-danger">*</span>')->class('form-control-label')); ?>

                <?php echo e(html()->text('name', old('name'))->placeholder(__('message.name'))->class('form-control')); ?>

                <span class="text-danger" id="ajax_form_validation_name"></span>
            </div>

            <div class="form-group col-md-12">
                <?php echo e(html()->label(__('message.link').' <span class="text-danger">*</span>')->class('form-control-label')); ?>

                <?php echo e(html()->text('link', old('link'))->placeholder(__('message.link'))->class('form-control')); ?>

                <span class="text-danger" id="ajax_form_validation_link"></span>
            </div>

            <div class="form-group col-md-12">
                <label class="form-control-label" for="image"><?php echo e(__('message.image')); ?></label>
                <div class="custom-file">
                    <?php echo e(html()->file('couriercompanies_image')
                        ->class('custom-file-input')
                        ->id('couriercompanies_image')
                        ->attribute('data--target', 'couriercompanies_image_preview')
                        ->attribute('lang', 'en')
                        ->attribute('accept', 'image/*')); ?>

                    <label class="custom-file-label"><?php echo e(__('message.choose_file', ['file' => __('message.image')])); ?></label>
                </div>
                <span class="selected_file"></span>
            </div>

            <div class="col-md-6 mb-2">
                <?php if(isset($id) && getMediaFileExit($data, 'couriercompanies_image')): ?>
                    <img id="couriercompanies_image_preview" src="<?php echo e(getSingleMedia($data, 'couriercompanies_image' ?? 'images/default.png')); ?>" alt="image" class="attachment-image mt-1 couriercompanies_image_preview">
                <?php else: ?>
                    <img id="couriercompanies_image_preview" src="<?php echo e(asset('images/default.png')); ?>" alt="image" class="attachment-image mt-1 couriercompanies_image_preview">
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-md btn-secondary" data-dismiss="modal"><?php echo e(__('message.close')); ?></button>
            <button type="submit" class="btn btn-md btn-primary" id="btn_submit" data-form="ajax-submite-jquery-validation" ><?php echo e(isset($id) ?  __('message.update') : __('message.save')); ?></button>
        </div>
    </div>
</div>
<?php echo e(html()->form()->close()); ?>

<script>
    $(document).ready(function () {
            $("form").on("submit", function () {
            $(this).find(":submit").prop("disabled", true);
        });
        formValidation("#courier_companies_form", {
            name: { required: true },
        }, {
            name: { required: "<?php echo e(__('message.please_enter_name')); ?>"},
        });
    });
</script>

<?php /**PATH C:\flutter\src\UiTMToGo_laravel_COMPLETE_20251226_172824\UiTMToGo_laravel\resources\views/couriercompanies/form.blade.php ENDPATH**/ ?>