@extends('global.datatable')

@section('datatableFilter')
    <div class="card-header border-bottom-0">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <h5 class="font-weight-bold">Filters</h5>
        </div>
        <div class="row mt-2">
            <div class="col-md-3">
                <select class="form-control" id="filter_category">
                    <option value="">All Categories</option>
                    @foreach($categories ?? [] as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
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
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            $('#applyFilters').on('click', function () {
                var url = '{{ route("marketplace.items.index") }}';
                var params = [];

                if ($('#filter_category').val()) params.push('category_id=' + $('#filter_category').val());
                if ($('#filter_status').val()) params.push('status=' + $('#filter_status').val());
                if ($('#filter_condition').val()) params.push('condition=' + $('#filter_condition').val());

                if (params.length > 0) url += '?' + params.join('&');
                window.location.href = url;
            });

            $('#resetFilters').on('click', function () {
                window.location.href = '{{ route("marketplace.items.index") }}';
            });
        });
    </script>
@endpush