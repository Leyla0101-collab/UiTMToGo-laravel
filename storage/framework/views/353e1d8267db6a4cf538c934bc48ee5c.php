<div id="loading">
    <?php echo $__env->make('partials._body_loader', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</div>
<?php echo $__env->make('partials._body_header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<head>
    <style>
        :root {
            --site-color: <?php echo e($themeColor); ?>;
        }
    </style>
</head>

<?php echo $__env->make('partials._body_sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div id="remoteModelData" class="modal fade" role="dialog"></div>
<div class="content-page">
    <?php echo e($slot); ?>

</div>

<?php echo $__env->make('partials._body_footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php echo $__env->make('partials._scripts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php echo $__env->make('partials._dynamic_script', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php /**PATH C:\Users\norla\Downloads\UiTMToGo_laravel_COMPLETE_20251226_172824\UiTMToGo_laravel\resources\views/partials/_body.blade.php ENDPATH**/ ?>