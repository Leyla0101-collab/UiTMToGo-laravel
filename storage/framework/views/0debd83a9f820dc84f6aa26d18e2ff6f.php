<?php
    $auth_user= authSession();
?>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($deleted_at != null): ?>

    <div class="d-flex justify-content-end align-items-center">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($auth_user->can('document-edit')): ?>
        <a class="mr-2" href="<?php echo e(route('document.restore', ['id' => $id ,'type'=>'restore'])); ?>" data--confirmation--restore="true" title="<?php echo e(__('message.restore_title')); ?>"><i class="ri-refresh-line" style="font-size:18px"></i></a>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php echo e(html()->form('DELETE', route('document.force.delete', [$id, 'type' => 'forcedelete']))->attribute('data--submit', 'document'.$id)->open()); ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($auth_user->can('document-delete')): ?>
                    <a class="mr-2 text-danger" href="javascript:void(0)" data--submit="document<?php echo e($id); ?>"
                        data--confirmation='true' data-title="<?php echo e(__('message.delete_form_title',['form'=> __('message.document') ])); ?>"
                        title="<?php echo e(__('message.force_delete_form_title',['form'=>  __('message.document') ])); ?>"
                        data-message='<?php echo e(__("message.force_delete_msg")); ?>'>
                        <i class="ri-delete-bin-2-fill" style="font-size:18px"></i>
                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
        <?php echo e(html()->form()->close()); ?>

<?php else: ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($action_type == 'status'): ?>
        <div class=" custom-switch custom-switch-text custom-switch-color custom-control-inline">
            <div class="custom-switch-inner">
                <input type="checkbox" class="custom-control-input bg-success change_status" data-type="document" id="<?php echo e($data->id); ?>" data-id="<?php echo e($data->id); ?>" <?php echo e(($data->status == '0' ? 0 : 1) ? 'checked' : ''); ?> value="<?php echo e($data->id); ?>">
                <label class="custom-control-label" for="<?php echo e($data->id); ?>" data-on-label="Yes" data-off-label="No"></label>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($action_type == 'action'): ?>
        <div class="d-flex justify-content-end align-items-center">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($auth_user->can('document-edit')): ?>
            <a class="mr-2 jqueryvalidationLoadRemoteModel" href="<?php echo e(route('document.edit', $id)); ?>" title="<?php echo e(__('message.update_form_title',['form' => __('message.document') ])); ?>"><i class="fas fa-edit text-primary"></i></a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($auth_user->can('document-delete')): ?>
                <?php echo e(html()->form('DELETE', route('document.destroy', $id))->attribute('data--submit', 'document'.$id)->open()); ?>

                    <a class="mr-2 text-danger" href="javascript:void(0)" data--submit="document<?php echo e($id); ?>"
                        data--confirmation='true' data-title="<?php echo e(__('message.delete_form_title',['form'=> __('message.document') ])); ?>"
                        title="<?php echo e(__('message.delete_form_title',['form'=>  __('message.document') ])); ?>"
                        data-message='<?php echo e(__("message.delete_msg")); ?>'>
                        <i class="fas fa-trash-alt"></i>
                    </a>
                <?php echo e(html()->form()->close()); ?>

            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH C:\flutter\src\UiTMToGo_laravel_COMPLETE_20251226_172824\UiTMToGo_laravel\resources\views/document/action.blade.php ENDPATH**/ ?>