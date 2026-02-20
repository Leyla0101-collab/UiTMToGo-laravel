<?php echo html()->modelForm($setting_value, 'POST', route('settingUpdate'))->open(); ?>

<?php echo html()->hidden('id',  null)->class('form-control'); ?>

<?php echo html()->hidden('page', $page)->class('form-control'); ?>

    <div class="row">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $setting; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-12 col-sm-12 card shadow mb-10">
                <div class="card-header">
                    <h4><?php echo e($pageTitle); ?></h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $value; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub_key => $sub_value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $data = null;
                                foreach($setting_value as $v) {
                         
                                    if ($v->key == $sub_key) {
                                        $data = $v;
                                    }
                                }
                            ?>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <?php echo html()->hidden('type[]', $sub_key)->class('form-control'); ?>

                                    <?php echo html()->hidden('key[]', $sub_key); ?>

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($key == 'register_setting'): ?>
                                        <div class="custom-switch custom-switch-color custom-control-inline">
                                            <?php echo html()->hidden('value['.$loop->index.']', 0); ?>

                                            <?php echo html()->checkbox('value['.$loop->index.']', 1)->checked(isset($data) && $data->value == 1)->class('custom-control-input bg-success float-right')->id($sub_key); ?>

                                            <?php echo html()->label(__('message.' . $sub_key))->for($sub_key)->class('custom-control-label'); ?>

                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
<?php echo html()->submit(__('message.save'))->class('btn btn-md btn-primary float-md-right'); ?>

<?php echo html()->form()->close(); ?>

<?php /**PATH /Users/syahrul/Downloads/UiTMtoGo/UiTMtoGo_laravel/resources/views/setting/register-setting.blade.php ENDPATH**/ ?>