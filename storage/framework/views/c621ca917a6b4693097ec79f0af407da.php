<script>

	(function($) { 

	    "use strict"; 
	    
	    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Session::has('success')): ?>
	        Snackbar.show({text: '<?php echo e(Session::get('success')); ?>', pos: 'bottom-center'});
	    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

	    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Session::has('error')): ?>
	        Snackbar.show({text: '<?php echo e(Session::get("error")); ?>', pos: 'bottom-center',backgroundColor: '#dc3545',actionTextColor: 'white'});
	    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

	    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Session::has('errors') || ( isset($errors) && is_array($errors) && $errors->any())): ?>
	        Snackbar.show({text: '<?php echo e($errors->first()); ?>', pos: 'bottom-center',backgroundColor: '#dc3545',actionTextColor: 'white'});
	    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

	})(jQuery); 

</script>
<?php /**PATH C:\Users\norla\Downloads\UiTMToGo_laravel_COMPLETE_20251226_172824\UiTMToGo_laravel\resources\views/helper/app_message.blade.php ENDPATH**/ ?>