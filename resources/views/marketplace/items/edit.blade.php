<x-master-layout>
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{ $pageTitle }}</h4>
                        <a href="{{ route('marketplace.items.show', $item->id) }}" class="btn btn-sm btn-secondary float-right">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                    <div class="card-body">
                        {{ html()->modelForm($item, 'PUT', route('marketplace.items.update', $item->id))->open() }}

                        <div class="row">
                            <div class="form-group col-md-6">
                                {{ html()->label('Item Title', 'title')->class('form-control-label') }}
                                {{ html()->text('title', $item->title)->class('form-control')->attribute('readonly', true) }}
                            </div>

                            <div class="form-group col-md-6">
                                {{ html()->label('Status <span class="text-danger">*</span>', 'status')->class('form-control-label') }}
                                {{ html()->select('status', [
                                    'pending' => 'Pending',
                                    'active' => 'Active',
                                    'sold' => 'Sold',
                                    'inactive' => 'Inactive'
                                ], old('status', $item->status))->class('form-control select2js') }}
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <strong>Note:</strong> Only the item status can be changed by admins. Other details can only be modified by the item owner.
                        </div>

                        <div class="mt-3">
                            {{ html()->submit('Update Status')->class('btn btn-primary') }}
                            <a href="{{ route('marketplace.items.show', $item->id) }}" class="btn btn-secondary">Cancel</a>
                        </div>

                        {{ html()->form()->close() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-master-layout>