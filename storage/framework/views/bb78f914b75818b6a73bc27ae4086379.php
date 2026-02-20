<?php echo html()->form('POST', route('envSetting'))->attribute('data-toggle', 'validator')->open(); ?>

<?php echo html()->hidden('id',  null)->class('form-control'); ?>

<?php echo html()->hidden('page', $page)->class('form-control'); ?>

<?php echo html()->hidden('type', 'mail')->class('form-control'); ?>


    
    <div class="col-md-12 mt-20">
        <div class="row">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = config('constant.MAIL_SETTING'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-control-label text-capitalize"><?php echo e(strtolower(str_replace('_',' ',$key))); ?></label>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if( !env('APP_DEMO') && auth()->user()->hasRole('admin')): ?>
                            <input type="<?php echo e($key=='MAIL_PASSWORD'?'password':'text'); ?>" value="<?php echo e($value); ?>" name="ENV[<?php echo e($key); ?>]" class="form-control" placeholder="<?php echo e(config('constant.MAIL_PLACEHOLDER.'.$key)); ?>">
                        <?php else: ?>
                            <input type="<?php echo e($key=='MAIL_PASSWORD'?'password':'text'); ?>" value="" name="ENV[<?php echo e($key); ?>]" class="form-control" placeholder="<?php echo e(config('constant.MAIL_PLACEHOLDER.'.$key)); ?>">
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>

<?php echo html()->submit(__('message.save'))->class('btn btn-md btn-primary float-md-right'); ?>

<?php echo html()->form()->close(); ?><?php /**PATH /Users/syahrul/Downloads/UiTMtoGo/UiTMtoGo_laravel/resources/views/setting/mail-setting.blade.php ENDPATH**/ ?>