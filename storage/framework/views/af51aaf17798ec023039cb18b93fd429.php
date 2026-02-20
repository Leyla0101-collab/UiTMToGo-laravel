<link rel="shortcut icon" class="site_favicon_preview" href="<?php echo e(getSingleMedia(appSettingData('get'), 'site_favicon', null)); ?>" />
<link rel="stylesheet" href="<?php echo e(asset('css/backend-bundle.min.css')); ?>"/>
<link rel="stylesheet" href="<?php echo e(asset('css/backend.css')); ?>"/>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(mighty_language_direction() == 'rtl'): ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/rtl.css')); ?>">
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<link rel="stylesheet" href="<?php echo e(asset('vendor/@fortawesome/fontawesome-free/css/all.min.css')); ?>"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
<link rel="stylesheet" href="<?php echo e(asset('vendor/remixicon/fonts/remixicon.css')); ?>"/>
<link rel="stylesheet" href="<?php echo e(asset('css/vendor/select2.min.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('vendor/confirmJS/jquery-confirm.min.css')); ?>"/>
<link rel="stylesheet" href="<?php echo e(asset('vendor/magnific-popup/css/magnific-popup.css')); ?>"/>
<link rel="stylesheet" href="<?php echo e(asset('css/custom.css')); ?>">
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($assets) && in_array('phone', $assets)): ?>
    <link rel="stylesheet" href="<?php echo e(asset('vendor/intlTelInput/css/intlTelInput.css')); ?>">
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<link rel="stylesheet" href="<?php echo e(asset('css/sweetalert2.min.css')); ?>">
<?php /**PATH C:\Users\norla\Downloads\UiTMToGo_laravel_COMPLETE_20251226_172824\UiTMToGo_laravel\resources\views/partials/_head.blade.php ENDPATH**/ ?>