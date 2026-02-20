<?php

namespace App\DataTables;

use App\Models\MarketplaceItem;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;
use App\Traits\DataTableTrait;

class MarketplaceItemDataTable extends DataTable
{
    use DataTableTrait;

    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->addColumn('checkbox', function ($row) {
                return '<input type="checkbox" class="select-table-row-checked-values" id="datatable-row-' . $row->id . '" name="datatable_ids[]" value="' . $row->id . '" onclick="dataTableRowCheck(' . $row->id . ')">';
            })
            ->editColumn('first_image', function ($row) {
                $image = $row->first_image ? asset('storage/' . $row->first_image) : asset('images/placeholder.jpg');
                return '<img src="' . $image . '" alt="Item" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">';
            })
            ->editColumn('title', function ($row) {
                return '<a href="' . route('marketplace.items.show', $row->id) . '" class="text-primary">' . \Illuminate\Support\Str::limit($row->title, 40) . '</a>';
            })
            ->editColumn('seller', function ($row) {
                return optional($row->user)->name ?? '-';
            })
            ->editColumn('category', function ($row) {
                return optional($row->category)->name ?? '-';
            })
            ->editColumn('price', function ($row) {
                return $row->price_formatted;
            })
            ->editColumn('condition', function ($row) {
                $colors = [
                    'new' => 'success',
                    'like_new' => 'info',
                    'used' => 'warning',
                    'poor' => 'danger'
                ];
                $color = $colors[$row->condition] ?? 'secondary';
                $label = ucwords(str_replace('_', ' ', $row->condition));
                return '<span class="badge badge-' . $color . '">' . $label . '</span>';
            })
            ->editColumn('status', function ($row) {
                $colors = [
                    'active' => 'success',
                    'sold' => 'secondary',
                    'pending' => 'warning',
                    'inactive' => 'danger'
                ];
                $color = $colors[$row->status] ?? 'secondary';
                return '<span class="badge badge-' . $color . '">' . ucfirst($row->status) . '</span>';
            })
            ->editColumn('views_count', function ($row) {
                return '<span class="badge badge-light">' . $row->views_count . '</span>';
            })
            ->editColumn('created_at', function ($row) {
                return dateAgoFormate($row->created_at, true);
            })
            ->addColumn('action', function ($row) {
                $showUrl = route('marketplace.items.show', $row->id);
                $editUrl = route('marketplace.items.edit', $row->id);
                $deleteUrl = route('marketplace.items.destroy', $row->id);

                return '<div class="d-flex gap-2">
                    <a class="btn btn-sm btn-info" href="' . $showUrl . '" title="View">
                        <i class="fas fa-eye"></i>
                    </a>
                    <a class="btn btn-sm btn-primary" href="' . $editUrl . '" title="Edit">
                        <i class="fas fa-edit"></i>
                    </a>
                    <a class="btn btn-sm btn-danger delete-confirm" data-url="' . $deleteUrl . '" title="Delete">
                        <i class="fas fa-trash"></i>
                    </a>
                </div>';
            })
            ->filter(function ($query) {
                if (request()->has('category_id')) {
                    $query->where('category_id', request('category_id'));
                }
                if (request()->has('status')) {
                    $query->where('status', request('status'));
                }
                if (request()->has('condition')) {
                    $query->where('condition', request('condition'));
                }
            })
            ->addIndexColumn()
            ->rawColumns(['action', 'status', 'checkbox', 'first_image', 'title', 'condition', 'views_count']);
    }

    public function query(MarketplaceItem $model)
    {
        return $model->newQuery()
            ->with(['user', 'category'])
            ->orderBy('created_at', 'desc');
    }

    protected function getColumns()
    {
        return [
            Column::make('checkbox')
                ->searchable(false)
                ->title('<input type="checkbox" class="select-all-table" name="select_all" id="select-all-table">')
                ->orderable(false)
                ->width(60),
            ['data' => 'id', 'name' => 'id', 'title' => 'ID'],
            ['data' => 'first_image', 'name' => 'first_image', 'title' => 'Image', 'orderable' => false, 'searchable' => false],
            ['data' => 'title', 'name' => 'title', 'title' => 'Title'],
            ['data' => 'seller', 'name' => 'user.name', 'title' => 'Seller'],
            ['data' => 'category', 'name' => 'category.name', 'title' => 'Category'],
            ['data' => 'price', 'name' => 'price', 'title' => 'Price'],
            ['data' => 'condition', 'name' => 'condition', 'title' => 'Condition'],
            ['data' => 'status', 'name' => 'status', 'title' => 'Status'],
            ['data' => 'views_count', 'name' => 'views_count', 'title' => 'Views'],
            ['data' => 'created_at', 'name' => 'created_at', 'title' => 'Created'],
            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->width(120)
                ->addClass('text-center hide-search'),
        ];
    }
}
