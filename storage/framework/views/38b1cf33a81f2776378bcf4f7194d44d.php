<?php
    $auth_user = authSession();
?>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($delete_at != null): ?>
    <div class="d-flex justify-content-end align-items-center">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($auth_user->can('order-edit')): ?>
            <a class="mr-2" href="<?php echo e(route('order.restore', ['id' => $id ,'type'=>'restore'])); ?>" data--confirmation--restore="true" title="<?php echo e(__('message.restore_title')); ?>"><i class="ri-refresh-line" style="font-size:18px"></i></a>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php echo e(html()->form('DELETE', route('order.force.delete', ['id' => $id, 'type' => 'forcedelete']))->attribute('data--submit', 'order' . $id)->open()); ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($auth_user->can('order-delete')): ?>
                <a class="mr-2 text-danger" href="javascript:void(0)" data--submit="order<?php echo e($id); ?>"
                    data--confirmation="true"
                    data-title="<?php echo e(__('message.delete_form_title', ['form' => __('message.order')])); ?>"
                    title="<?php echo e(__('message.force_delete_form_title', ['form' => __('message.order')])); ?>"
                    data-message="<?php echo e(__('message.force_delete_msg')); ?>">
                    <i class="ri-delete-bin-2-fill" style="font-size:18px"></i>
                </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php echo e(html()->form()->close()); ?>


    </div>
<?php else: ?>
    <div class="d-flex justify-content-end align-items-center">
    <?php echo e(html()->form('DELETE', route('order.destroy', $id))->attribute('data--submit', 'order' . $id)->open()); ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($auth_user->can('order-delete')): ?>
            <a class="mr-2 text-danger" href="javascript:void(0)" data--submit="order<?php echo e($id); ?>"
                data--confirmation="true"
                data-title="<?php echo e(__('message.delete_form_title', ['form' => __('message.order')])); ?>"
                title="<?php echo e(__('message.delete_form_title', ['form' => __('message.order')])); ?>"
                data-message="<?php echo e(__('message.delete_msg')); ?>">
                <i class="fas fa-trash-alt"></i>
            </a>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php echo e(html()->form()->close()); ?>


        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if( auth()->user()->hasRole(['admin','client']) && $order->status != 'draft' ): ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($auth_user->can('order-show')): ?>
            <a class="mr-2" href="<?php echo e(route('order.show',$id)); ?>"><i class="fas fa-eye text-secondary"></i></a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<?php /**PATH C:\Users\norla\Downloads\UiTMToGo_laravel_COMPLETE_20251226_172824\UiTMToGo_laravel\resources\views/order/action.blade.php ENDPATH**/ ?>