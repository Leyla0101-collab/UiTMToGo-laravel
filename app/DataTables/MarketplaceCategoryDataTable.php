<?php

namespace App\DataTables;

use App\Models\MarketplaceCategory;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;
use App\Traits\DataTableTrait;

class MarketplaceCategoryDataTable extends DataTable
{
    use DataTableTrait;

    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->addColumn('checkbox', function ($row) {
                return '<input type="checkbox" class="select-table-row-checked-values" id="datatable-row-' . $row->id . '" name="datatable_ids[]" value="' . $row->id . '" onclick="dataTableRowCheck(' . $row->id . ')">';
            })
            ->editColumn('icon', function ($row) {
                return '<span style="font-size: 24px;">' . ($row->icon ?? '📦') . '</span>';
            })
            ->editColumn('status', function ($data) {
                $checked = $data->status == 1 ? 'checked' : '';
                return '<div class="custom-control custom-switch">
                    <input type="checkbox" class="custom-control-input change_status" data-type="marketplace_category_status" id="customSwitch' . $data->id . '" data-id="' . $data->id . '" ' . $checked . '>
                    <label class="custom-control-label" for="customSwitch' . $data->id . '"></label>
                </div>';
            })
            ->editColumn('items_count', function ($row) {
                return '<span class="badge badge-primary">' . $row->items()->count() . '</span>';
            })
            ->editColumn('created_at', function ($row) {
                return dateAgoFormate($row->created_at, true);
            })
            ->addColumn('action', function ($row) {
                $editUrl = route('marketplace.categories.edit', $row->id);
                $deleteUrl = route('marketplace.categories.destroy', $row->id);

                return '<div class="d-flex gap-2">
                    <a class="btn btn-sm btn-primary" href="' . $editUrl . '" title="Edit">
                        <i class="fas fa-edit"></i>
                    </a>
                    <a class="btn btn-sm btn-danger delete-confirm" data-url="' . $deleteUrl . '" title="Delete">
                        <i class="fas fa-trash"></i>
                    </a>
                </div>';
            })
            ->addIndexColumn()
            ->rawColumns(['action', 'status', 'checkbox', 'icon', 'items_count']);
    }

    public function query(MarketplaceCategory $model)
    {
        return $model->newQuery()->orderBy('display_order', 'asc')->orderBy('created_at', 'desc');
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
            ['data' => 'icon', 'name' => 'icon', 'title' => 'Icon'],
            ['data' => 'name', 'name' => 'name', 'title' => 'Name'],
            ['data' => 'display_order', 'name' => 'display_order', 'title' => 'Order'],
            ['data' => 'items_count', 'name' => 'items_count', 'title' => 'Items', 'searchable' => false],
            ['data' => 'created_at', 'name' => 'created_at', 'title' => 'Created'],
            ['data' => 'status', 'name' => 'status', 'title' => 'Status'],
            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->width(100)
                ->addClass('text-center hide-search'),
        ];
    }
}
