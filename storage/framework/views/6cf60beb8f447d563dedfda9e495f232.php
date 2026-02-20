
<?php echo html()->form('GET')->open(); ?>

<div class="row p-2">
    <div class="form-group col-md-2">
        <?php echo html()->label(__('message.status') . ' <span class="text-danger">*</span>')->for('status')->class('form-control-label'); ?>

        <?php echo html()->select('status', ['' => __('message.all'),'requested' => __('message.requested'),'approved' => __('message.approved'),
                'decline' => __('message.declined')], $params['status'] ?? old($params['status']))->class('form-control select2js')
                ->id('status-select'); ?>        
    </div>
    <div class="form-group col-sm-0 mt-3" id="apply-filter-container">
        <?php echo html()->button(__('message.apply_filter'))->class('btn btn-sm btn-warning text-white mt-3 pt-2 pb-2'); ?>

    </div>
    <div class="form-group col-sm-2 mt-3"  id="reset-button-container">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($reset_file_button)): ?>
        <?php echo $reset_file_button; ?>

        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>
<?php echo html()->form()->close(); ?>

<?php /**PATH C:\flutter\src\UiTMToGo_laravel_COMPLETE_20251226_172824\UiTMToGo_laravel\resources\views/global/withdrawrequest-datatable.blade.php ENDPATH**/ ?>