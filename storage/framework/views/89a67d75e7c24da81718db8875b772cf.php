<?php $__env->startSection('datatableFilter'); ?>
    <div class="card-header border-bottom-0">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <h5 class="font-weight-bold">Filters</h5>
        </div>
        <div class="row mt-2">
            <div class="col-md-3">
                <select class="form-control" id="filter_category">
                    <option value="">All Categories</option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $categories ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($category->id); ?>"><?php echo e($category->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-control" id="filter_status">
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="pending">Pending</option>
                    <option value="sold">Sold</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-control" id="filter_condition">
                    <option value="">All Conditions</option>
                    <option value="new">New</option>
                    <option value="like_new">Like New</option>
                    <option value="used">Used</option>
                    <option value="poor">Poor</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="button" class="btn btn-primary" id="applyFilters">Apply</button>
                <button type="button" class="btn btn-secondary" id="resetFilters">Reset</button>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        $(document).ready(function () {
            $('#applyFilters').on('click', function () {
                var url = '<?php echo e(route("marketplace.items.index")); ?>';
                var params = [];

                if ($('#filter_category').val()) params.push('category_id=' + $('#filter_category').val());
                if ($('#filter_status').val()) params.push('status=' + $('#filter_status').val());
                if ($('#filter_condition').val()) params.push('condition=' + $('#filter_condition').val());

                if (params.length > 0) url += '?' + params.join('&');
                window.location.href = url;
            });

            $('#resetFilters').on('click', function () {
                window.location.href = '<?php echo e(route("marketplace.items.index")); ?>';
            });
        });
    </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('global.datatable', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\norla\Downloads\UiTMToGo_laravel_COMPLETE_20251226_172824\UiTMToGo_laravel\resources\views/marketplace/items/index.blade.php ENDPATH**/ ?>