<x-master-layout>
    <div>
        <?php $id = $id ?? null;?>
        @if(isset($id))
            {{ html()->modelForm($data, 'PATCH', route('marketplace.categories.update', $id))->attribute('id', 'category_form')->open() }}
        @else
            {{ html()->form('POST', route('marketplace.categories.store'))->attribute('id', 'category_form')->open() }} 
        @endif
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title">
                            <h4 class="card-title">{{ $pageTitle }}</h4>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="new-user-info">
                            <div class="row">
                                <div class="form-group col-md-6">
                                    {{ html()->label('Name <span class="text-danger">*</span>', 'name')->class('form-control-label') }}
                                    {{ html()->text('name', old('name'))->class('form-control')->placeholder('Category Name') }}
                                </div>

                                <div class="form-group col-md-6">
                                    {{ html()->label('Slug', 'slug')->class('form-control-label') }}
                                    {{ html()->text('slug', old('slug'))->class('form-control')->placeholder('Leave empty to auto-generate') }}
                                </div>

                                <div class="form-group col-md-6">
                                    {{ html()->label('Icon (Emoji)', 'icon')->class('form-control-label') }}
                                    {{ html()->text('icon', old('icon'))->class('form-control')->placeholder('📦') }}
                                </div>

                                <div class="form-group col-md-6">
                                    {{ html()->label('Display Order', 'display_order')->class('form-control-label') }}
                                    {{ html()->number('display_order', old('display_order', 0))->class('form-control') }}
                                </div>

                                <div class="form-group col-md-12">
                                    {{ html()->label('Description', 'description')->class('form-control-label') }}
                                    {{ html()->textarea('description', old('description'))->class('form-control')->rows(3) }}
                                </div>

                                <div class="form-group col-md-12">
                                    <div class="custom-control custom-switch">
                                        {{ html()->checkbox('status', old('status', 1), 1)->class('custom-control-input')->id('status') }}
                                        <label class="custom-control-label" for="status">Active</label>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            {{ html()->submit(isset($id) ? 'Update' : 'Create')->class('btn btn-md btn-primary float-right') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{ html()->form()->close() }}
    </div>
</x-master-layout>
