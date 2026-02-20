<?php
    $auth_user= authSession();
?>
    <?php echo e(html()->form('DELETE', route('staticdata.destroy', $id))->attribute('data--submit', 'staticdata'.$id)->open()); ?>

        <div class="d-flex justify-content-end align-items-center">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($auth_user->can('staticdata-edit')): ?>
                <a class="mr-2 loadRemoteModel" href="<?php echo e(route('staticdata.edit', $id)); ?>" title="<?php echo e(__('message.update_form_title',['form' => __('message.parceltype') ])); ?>"><i class="fas fa-edit text-primary"></i></a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($auth_user->can('staticdata-delete')): ?>
                <a class="mr-2 text-danger" href="javascript:void(0)" data--submit="staticdata<?php echo e($id); ?>"
                    data--confirmation='true' data-title="<?php echo e(__('message.delete_form_title',['form'=> __('message.parceltype') ])); ?>"
                    title="<?php echo e(__('message.delete_form_title',['form'=>  __('message.parceltype') ])); ?>"
                    data-message='<?php echo e(__("message.delete_msg")); ?>'>
                    <i class="fas fa-trash-alt"></i>
                </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    <?php echo e(html()->form()->close()); ?>


<?php /**PATH C:\flutter\src\UiTMToGo_laravel_COMPLETE_20251226_172824\UiTMToGo_laravel\resources\views/staticdata/action.blade.php ENDPATH**/ ?>