<x-master-layout>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{ $pageTitle }}</h4>
                        <a href="{{ route('marketplace.items.index') }}" class="btn btn-sm btn-secondary float-right">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- Images -->
                            <div class="col-md-6">
                                @if($item->images && count($item->images) > 0)
                                    <div id="itemImagesCarousel" class="carousel slide" data-ride="carousel">
                                        <div class="carousel-inner" style="border-radius: 8px; overflow: hidden;">
                                            @foreach($item->images as $index => $image)
                                                <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                                                    <img src="{{ asset('storage/' . $image) }}" class="d-block w-100"
                                                        style="max-height: 400px; object-fit: contain; background: #f5f5f5;"
                                                        alt="Item Image">
                                                </div>
                                            @endforeach
                                        </div>
                                        @if(count($item->images) > 1)
                                            <a class="carousel-control-prev" href="#itemImagesCarousel" role="button"
                                                data-slide="prev">
                                                <span class="carousel-control-prev-icon"></span>
                                            </a>
                                            <a class="carousel-control-next" href="#itemImagesCarousel" role="button"
                                                data-slide="next">
                                                <span class="carousel-control-next-icon"></span>
                                            </a>
                                        @endif
                                    </div>
                                @else
                                    <img src="{{ asset('images/placeholder.jpg') }}" class="img-fluid" alt="No image">
                                @endif
                            </div>

                            <!-- Details -->
                            <div class="col-md-6">
                                <h3>{{ $item->title }}</h3>
                                <h4 class="text-primary">{{ $item->price_formatted }}</h4>

                                <table class="table table-bordered mt-3">
                                    <tr>
                                        <th width="150">Category</th>
                                        <td>{{ $item->category->name ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Condition</th>
                                        <td><span
                                                class="badge badge-info">{{ ucwords(str_replace('_', ' ', $item->condition)) }}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Status</th>
                                        <td><span
                                                class="badge badge-{{ $item->status == 'active' ? 'success' : 'secondary' }}">{{ ucfirst($item->status) }}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Stock</th>
                                        <td>{{ $item->stock_quantity }}</td>
                                    </tr>
                                    <tr>
                                        <th>Location</th>
                                        <td>{{ $item->location ?? 'Not specified' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Delivery</th>
                                        <td>{{ $item->delivery_available ? 'Available' : 'Not available' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Meetup Only</th>
                                        <td>{{ $item->meetup_only ? 'Yes' : 'No' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Views</th>
                                        <td>{{ $item->views_count ?? 0 }}</td>
                                    </tr>
                                    <tr>
                                        <th>Seller</th>
                                        <td>{{ $item->user->name ?? 'Unknown' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Posted</th>
                                        <td>{{ $item->created_at->diffForHumans() }}</td>
                                    </tr>
                                </table>

                                <div class="mt-3">
                                    <a href="{{ route('marketplace.items.edit', $item->id) }}" class="btn btn-primary">
                                        <i class="fas fa-edit"></i> Edit Status
                                    </a>
                                    <form action="{{ route('marketplace.items.destroy', $item->id) }}" method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Are you sure you want to delete this item?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <div class="col-12 mt-4">
                                <h5>Description</h5>
                                <p>{{ $item->description }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-master-layout>