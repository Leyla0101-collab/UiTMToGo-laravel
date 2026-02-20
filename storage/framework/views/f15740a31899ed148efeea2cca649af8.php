<?php echo html()->modelForm($settings, 'POST', route('settingsUpdates'))->attribute('enctype', 'multipart/form-data')->attribute('data-toggle', 'validator')->open(); ?>

<?php echo html()->hidden('id', null)->class('form-control'); ?>

<?php echo html()->hidden('page', $page)->class('form-control'); ?>


<div class="row">
    <div class="col-lg-6">
        <div class="form-group">
            <label for="avatar" class="col-sm-3 form-control-label"><?php echo e(__('message.logo')); ?></label>
            <div class="col-sm-12">
                <div class="row">
                    <div class="col-sm-4">
                        <img src="<?php echo e(getSingleMedia($settings, 'site_logo')); ?>" width="100" id="site_logo_preview"
                            alt="site_logo" class="image site_logo site_logo_preview">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(getMediaFileExit($settings, 'site_logo')): ?>
                            <a class="text-danger remove-file"
                                href="<?php echo e(route('remove.file', ['id' => $settings->id, 'type' => 'site_logo'])); ?>"
                                data--submit="confirm_form" data--confirmation='true' data--ajax="true"
                                title='<?php echo e(__("message.remove_file_title", ["name" => __("message.image")])); ?>'
                                data-title='<?php echo e(__("message.remove_file_title", ["name" => __("message.image")])); ?>'
                                data-message='<?php echo e(__("message.remove_file_msg")); ?>'>
                                <i class="ri-close-circle-line"></i>
                            </a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <div class="col-sm-8">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(env('APP_DEMO') == true): ?>
                            <div class="alert alert-danger">
                                <?php echo e(__('message.demo_permission_denied')); ?>

                            </div>
                        <?php else: ?>
                            <div class="custom-file col-md-12">
                                <?php echo html()->file('site_logo')->class('custom-file-input custom-file-input-sm detail')->id('site_logo')->attribute('lang', 'en')->accept('image/*'); ?>

                                <?php echo html()->label(__('message.logo'))->for('site_logo')->class('custom-file-label'); ?>

                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </div>
        </div>



        <div class="form-group">
            <label for="avatar" class="col-sm-6 form-control-label"><?php echo e(__('message.favicon')); ?></label>
            <div class="col-sm-12">
                <div class="row">
                    <div class="col-sm-4">
                        <img src="<?php echo e(getSingleMedia($settings, 'site_favicon')); ?>" height="30" id="site_favicon_preview"
                            alt="site_favicon" class="image site_favicon site_favicon_preview">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(getMediaFileExit($settings, 'site_favicon')): ?>
                            <a class="text-danger remove-file"
                                href="<?php echo e(route('remove.file', ['id' => $settings->id, 'type' => 'site_favicon'])); ?>"
                                data--submit="confirm_form" data--confirmation='true' data--ajax="true"
                                title='<?php echo e(__("message.remove_file_title", ["name" => __("message.image")])); ?>'
                                data-title='<?php echo e(__("message.remove_file_title", ["name" => __("message.image")])); ?>'
                                data-message='<?php echo e(__("message.remove_file_msg")); ?>'>
                                <i class="ri-close-circle-line"></i>
                            </a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <div class="col-sm-8">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(env('APP_DEMO') == true): ?>
                            <div class="alert alert-danger">
                                <?php echo e(__('message.demo_permission_denied')); ?>

                            </div>
                        <?php else: ?>
                            <div class="custom-file col-md-12">
                                <?php echo html()->file('site_favicon')->class('custom-file-input custom-file-input-sm detail')->id('site_favicon')->attribute('lang', 'en')->accept('image/*'); ?>

                                <?php echo html()->label(__('message.site_favicon'))->for('site_dark_logo')->class('custom-file-label'); ?>

                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-group">
            <?php echo html()->label(__('message.site_name'))->for('site_name')->class('col-sm-6  form-control-label'); ?>

            <div class="col-sm-12">
                <?php echo html()->text('site_name', null)->class('form-control')->placeholder(__('message.site_name')); ?>

            </div>
        </div>

        <div class="form-group">
            <?php echo html()->label(__('message.site_description'))->for('site_description')->class('col-sm-6  form-control-label'); ?>

            <div class="col-sm-12">
                <?php echo html()->textarea('site_description', null)->class('form-control textarea')->placeholder(__('message.site_description'))->attribute('rows', '3'); ?>

            </div>
        </div>

        <div class="form-group">
            <?php echo html()->label(__('message.contact_email'))->for('contact_email')->class('col-sm-6  form-control-label'); ?>

            <div class="col-sm-12">
                <?php echo html()->text('support_email', null)->class('form-control')->placeholder(__('message.contact_email')); ?>

            </div>
        </div>

        <div class="form-group">
            <?php echo html()->label(__('message.contact_number'))->for('contact_number')->class('col-sm-6  form-control-label'); ?>

            <div class="col-sm-12">
                <?php echo html()->text('support_number', null)->class('form-control')->placeholder(__('message.contact_number')); ?>

            </div>
        </div>

        <div class="form-group">
            <?php echo html()->label(__('message.site_email'))->for('site_email')->class('col-sm-6  form-control-label'); ?>

            <div class="col-sm-12">
                <?php echo html()->text('site_email', null)->class('form-control')->placeholder(__('message.site_email')); ?>

            </div>
        </div>

    </div>
    <div class="col-lg-6">
        <div class="form-group">
            <?php echo html()->label(__('message.default_language'))->for('default_language')->class('col-sm-12  form-control-label'); ?>

            <div class="col-sm-12">
                <select class="form-control select2js default_language" name="env[DEFAULT_LANGUAGE]"
                    id="default_language">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = languagesArray(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $language): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($language['id']); ?>" <?php echo e(config('app.locale') == $language['id'] ? 'selected' : ''); ?>>
                            <?php echo e($language['title']); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </select>
            </div>
        </div>
        <div class="form-group">
            <?php echo html()->label(__('message.language_option'))->for('language_option')->class('col-sm-12  form-control-label'); ?>

            <div class="col-sm-12">
                <select class="form-control select2js language_option" name="language_option[]" id="language_option"
                    multiple>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = languagesArray(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $language): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(config('app.locale') == $language['id']): ?>
                            <option value="<?php echo e($language['id']); ?>" disabled=""><?php echo e($language['title']); ?></option>
                        <?php else: ?>
                            <option value="<?php echo e($language['id']); ?>" <?php echo e(in_array($language['id'], $settings->language_option) ? 'selected' : ''); ?>><?php echo e($language['title']); ?></option>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </select>
            </div>
        </div>

        <div class="form-group">
            <?php echo html()->label(__('message.currency'))->for('currency')->class('col-sm-6  form-control-label'); ?>

            <div class="col-sm-12">
                <?php
                    $currency_code = $settings->currency_code ?? 'USD';
                    $currency = currencyArray($currency_code);
                ?>
                <select class="form-control select2js" name="currency_code" id="currency_code">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = currencyArray(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $array): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($array['code']); ?>" <?php echo e($array['code'] == $currency_code ? 'selected' : ''); ?>>
                            ( <?php echo e($array['symbol']); ?> ) <?php echo e($array['name']); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </select>
            </div>
        </div>

        <div class="form-group">
            <?php echo html()->label(__('message.currency_position'))->for('currency_position')->class('col-sm-12  form-control-label'); ?>

            <div class="col-sm-12">
                <?php echo html()->select('currency_position', ['left' => __('message.left'), 'right' => __('message.right')], $settings->currency_position ?? 'left')->class('form-control select2js'); ?>

            </div>
        </div>

        <div class="form-group col-md-12">
            <?php echo html()->label(__('message.theme_color'))->for('bg_color_code')->class('col-sm-12  form-control-label'); ?>

            <div class="input-group">
                <?php echo html()->input('color', 'bg_color', $settings->color ?? '#5e3c9e')->class('form-control form-control-color')->id('bg_color_picker')->attribute('title', __('message.theme_color'))->required(); ?>

                <?php echo html()->text('color', $settings->color ?? '#5e3c9e')->placeholder(__('message.bg_color'))->class('form-control')->id('bg_color_code')->required(); ?>

            </div>
        </div>

        <div class="form-group">
            <?php echo html()->label(__('message.timezone'), 'timezone')->class('col-sm-12 form-control-label'); ?>

            <div class="col-sm-12">
                <?php echo html()->select('timezone', [auth()->user()->timezone => timeZoneList()[auth()->user()->timezone]])
    ->value(old('timezone'))
    ->class('form-control select2js')
    ->attribute('data-ajax--url', route('ajax-list', ['type' => 'timezone']))
    ->attribute('data-placeholder', __('message.select_field', ['name' => __('message.timezone')]))
    ->required(); ?>

            </div>
        </div>

        <div class="form-group">
            <?php echo html()->label(__('message.facebook_url'))->for('facebook_url')->class('col-sm-12  form-control-label'); ?>

            <div class="col-sm-12">
                <?php echo html()->text('facebook_ur', null)->class('form-control')->placeholder(__('message.enter_name', ['name' => __('message.facebook_url')])); ?>

            </div>
        </div>
        <div class="form-group">
            <?php echo html()->label(__('message.twitter_url'))->for('twitter_url')->class('col-sm-12  form-control-label'); ?>

            <div class="col-sm-12">
                <?php echo html()->text('twitter_url', null)->class('form-control')->placeholder(__('message.enter_name', ['name' => __('message.twitter_url')])); ?>

            </div>
        </div>

        <div class="form-group">
            <?php echo html()->label(__('message.linkedin_url'))->for('linkedin_url')->class('col-sm-12  form-control-label'); ?>

            <div class="col-sm-12">
                <?php echo html()->text('linkedin_url', null)->class('form-control')->placeholder(__('message.enter_name', ['name' => __('message.linkedin_url')])); ?>

            </div>
        </div>

        <div class="form-group">
            <?php echo html()->label(__('message.instagram_url'))->for('instagram_url')->class('col-sm-12  form-control-label'); ?>

            <div class="col-sm-12">
                <?php echo html()->text('instagram_url', null)->class('form-control')->placeholder(__('message.enter_name', ['name' => __('message.instagram_url')])); ?>

            </div>
        </div>

        <div class="form-group">
            <?php echo html()->label(__('message.copyright_text'))->for('copyright_text')->class('col-sm-12  form-control-label'); ?>

            <div class="col-sm-12">
                <?php echo html()->text('site_copyright', null)->class('form-control')->placeholder(__('message.enter_name', ['name' => __('message.site_copyright')])); ?>

            </div>
        </div>
        
    </div>
    <hr>
    <div class="col-lg-12">
        <div class="form-group">
            <div class="col-md-offset-3 col-sm-12 ">
                <?php echo html()->submit(__('message.save'))->class('btn btn-md btn-primary float-md-right'); ?>

            </div>
        </div>
    </div>
</div>
<?php echo html()->form()->close(); ?>

<script>
    function getExtension(filename) {
        var parts = filename.split('.');
        return parts[parts.length - 1];
    }
    function isImage(filename) {
        var ext = getExtension(filename);
        switch (ext.toLowerCase()) {
            case 'jpg':
            case 'jpeg':
            case 'png':
            case 'gif':
            case 'ico':
                return true;
        }
        return false;
    }
    function readURL(input, className) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            var res = isImage(input.files[0].name);
            if (res == false) {
                var msg = 'Image should be png/PNG, jpg/JPG & jpeg/JPG.';
                Snackbar.show({ text: msg, pos: 'bottom-right', backgroundColor: '#d32f2f', actionTextColor: '#fff' });
                $(input).val("");
                return false;
            }
            reader.onload = function (e) {
                $(document).find('img.' + className).attr('src', e.target.result);
                $(document).find("label." + className).text((input.files[0].name));
            }

            reader.readAsDataURL(input.files[0]);
        }
    }
    $(document).ready(function () {
        $('.select2js').select2();
        $(document).on('change', '#site_logo', function () {
            readURL(this, 'site_logo');
        });
        $(document).on('change', '#site_favicon', function () {
            readURL(this, 'site_favicon');
        });

        $('.default_language').on('change', function (e) {
            var id = $(this).val();
            $('.language_option option:disabled').prop('selected', true);
            $('.language_option option').prop('disabled', false);

            $('.language_option option').each(function (index, val) {
                var $this = $(this);
                if (id == $this.val()) {
                    $this.prop('disabled', true);
                    $this.prop('selected', false);
                }
            });
            $('.language_option').select2("destroy").select2();
        });
        function colorCodeInput() {
            var colorCode = $('#bg_color_code').val();
            if (colorCode[0] !== '#') {
                colorCode = '#' + colorCode;
            }
            $('#bg_color_code').val(colorCode);
        }

        $('#bg_color_code').on('input', function () {
            colorCodeInput();
            var colorCode = $(this).val();
            $('#bg_color_picker').val(colorCode);
        });

        $('#bg_color_picker').on('input', function () {
            var selectedColor = $(this).val();
            $('#bg_color_code').val(selectedColor);
        });

        colorCodeInput();
    })
</script><?php /**PATH /Users/syahrul/Downloads/UiTMtoGo/UiTMtoGo_laravel/resources/views/setting/general-setting.blade.php ENDPATH**/ ?>