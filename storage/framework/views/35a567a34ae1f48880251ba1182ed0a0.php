<?php $id = $id ?? null;?>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($id)): ?>
    <?php echo e(html()->modelForm($data, 'PATCH', route('staticdata.update', $id))->id('parceltype_form')->open()); ?>

<?php else: ?>
    <?php echo e(html()->form('POST', route('staticdata.store'))->id('parceltype_form')->open()); ?>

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
                <?php echo e(html()->label(__('message.label') . ' <span class="text-danger">*</span>')->class('form-control-label')); ?>

                <?php echo e(html()->text('label', old('label'))->placeholder(__('message.label'))->class('form-control')); ?>

                <span class="text-danger" id="ajax_form_validation_label"></span>
            </div>
            <div class="form-group col-md-12">
                <?php echo e(html()->label(__('message.service_rate'))->class('form-control-label')); ?>

                <?php echo e(html()->number('service_rate', old('service_rate'), ['step' => '0.01', 'min' => '0'])->placeholder('0.00')->class('form-control')); ?>

                <small class="form-text text-muted"><?php echo e(__('message.service_rate')); ?> - Leave empty for non-service
                    types</small>
                <span class="text-danger" id="ajax_form_validation_service_rate"></span>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-md btn-secondary"
                data-dismiss="modal"><?php echo e(__('message.close')); ?></button>
            <button type="submit" class="btn btn-md btn-primary" id="btn_submit"
                data-form="ajax-submite-jquery-validation"><?php echo e(isset($id) ? __('message.update') : __('message.save')); ?></button>
        </div>
    </div>
</div>
<?php echo e(html()->form()->close()); ?>

<script>
    $(document).ready(function () {
        $("form").on("submit", function () {
            $(this).find(":submit").prop("disabled", true);
        });
        formValidation("#parceltype_form", {
            label: { required: true },
        }, {
            label: { required: "<?php echo e(__('message.please_enter_label')); ?>" },
        });
    });
</script><?php /**PATH C:\flutter\src\UiTMToGo_laravel_COMPLETE_20251226_172824\UiTMToGo_laravel\resources\views/staticdata/form.blade.php ENDPATH**/ ?>