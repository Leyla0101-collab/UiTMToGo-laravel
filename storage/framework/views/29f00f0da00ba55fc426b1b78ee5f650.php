<?php echo html()->form('POST', route('deliverymandocument.store', ['id' => $id]))->id('documentId_' . $id)->attribute('data--submit', 'deliverymandocument' . $id)->open(); ?>


    <?php echo html()->hidden('delivery_man_id', $data->delivery_man_id); ?>

    <?php echo html()->hidden('document_id', $data->document_id); ?>


    <div class="form-group">
        <?php echo html()->select('is_verified', [
                '0' => __('message.pending'),
                '1' => __('message.approved'),
                '2' => __('message.rejected')
            ], $data->is_verified ?? '2')->class('form-control select2js')->required()->id('statusDropdown_' . $id)->attribute('onchange', 'submitForm(' . $id . ')'); ?>

    </div>

<?php echo html()->form()->close(); ?>



<script>
    function submitForm(id) {
        var statusDropdown = document.getElementById('statusDropdown_' + id);
        var form = document.getElementById('documentId_' + id);
        var isVerified = statusDropdown.value
        var confirmationMessage;

        if (isVerified == 1) {
            confirmationMessage = '<?php echo e(__("message.approve_document")); ?>';
        } else if (isVerified == 2) {
            confirmationMessage = '<?php echo e(__("message.reject_document")); ?>';
        } else if (isVerified == 0) {
            confirmationMessage = '<?php echo e(__("message.are_you_sure")); ?>';
        }

        if (confirm(confirmationMessage)) {
            var url = "<?php echo e(route('deliverymandocument.action', ':id')); ?>";
            url = url.replace(':id', id);
            form.submit();
        } else {
            statusDropdown.value = '<?php echo e($data["is_verified"]); ?>';
        }
    }
</script>

<?php /**PATH C:\flutter\src\UiTMToGo_laravel_COMPLETE_20251226_172824\UiTMToGo_laravel\resources\views/deliverymandocument/action.blade.php ENDPATH**/ ?>