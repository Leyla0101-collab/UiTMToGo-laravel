<?php
    $auth_user= authSession();
?>
<div class="d-flex justify-content-end align-items-center">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($auth_user->can('push notification-delete')): ?>
        <a class="btn btn-sm btn-icon  me-2" href="<?php echo e(route('resend.pushnotification', $id)); ?>" data-bs-toggle="tooltip" title="<?php echo e(__('message.resend_pushnotification')); ?>">
            <i class="fa fa-paper-plane" aria-hidden="true"></i>
        </a>
        <?php echo e(html()->form('DELETE', route('pushnotification.destroy', $id))->attribute('data--submit', 'pushnotification'.$id)->open()); ?>

                <div class="d-flex justify-content-end align-items-center">    
                    <a class="mr-2 text-danger" href="javascript:void(0)" data--submit="pushnotification<?php echo e($id); ?>" 
                        data--confirmation='true' data-title="<?php echo e(__('message.delete_form_title',['form'=> __('message.pushnotification') ])); ?>"
                        title="<?php echo e(__('message.delete_form_title',[ 'form'=>  __('message.pushnotification') ])); ?>"
                        data-message='<?php echo e(__("message.delete_msg")); ?>'>
                        <i class="fas fa-trash-alt"></i>
                    </a>
                </div>
        <?php echo e(html()->form()->close()); ?>

    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div><?php /**PATH C:\Users\norla\Downloads\UiTMToGo_laravel_COMPLETE_20251226_172824\UiTMToGo_laravel\resources\views/push_notification/action.blade.php ENDPATH**/ ?>