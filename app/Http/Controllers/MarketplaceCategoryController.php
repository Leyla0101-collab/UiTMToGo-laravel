<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\DataTables\MarketplaceCategoryDataTable;
use App\Models\MarketplaceCategory;
use Illuminate\Support\Str;

class MarketplaceCategoryController extends Controller
{
    public function index(MarketplaceCategoryDataTable $dataTable)
    {
        $pageTitle = 'Marketplace Categories';
        $button = '<a href="' . route('marketplace.categories.create') . '" class="float-right btn btn-sm btn-primary"><i class="fa fa-plus-circle"></i> Add Category</a>';

        return $dataTable->render('global.datatable', compact('pageTitle', 'button'));
    }

    public function create()
    {
        $pageTitle = 'Add Category';
        return view('marketplace.categories.form', compact('pageTitle'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:marketplace_categories,slug',
            'icon' => 'nullable|string|max:10',
            'description' => 'nullable|string',
            'display_order' => 'nullable|integer',
        ]);

        $data = $request->all();
        $data['slug'] = $request->slug ?? Str::slug($request->name);
        $data['status'] = $request->has('status') ? 1 : 0;

        MarketplaceCategory::create($data);

        return redirect()->route('marketplace.categories.index')->withSuccess('Category created successfully');
    }

    public function edit($id)
    {
        $pageTitle = 'Edit Category';
        $data = MarketplaceCategory::findOrFail($id);

        return view('marketplace.categories.form', compact('data', 'pageTitle', 'id'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:marketplace_categories,slug,' . $id,
            'icon' => 'nullable|string|max:10',
            'description' => 'nullable|string',
            'display_order' => 'nullable|integer',
        ]);

        $category = MarketplaceCategory::findOrFail($id);

        $data = $request->all();
        $data['slug'] = $request->slug ?? Str::slug($request->name);
        $data['status'] = $request->has('status') ? 1 : 0;

        $category->update($data);

        return redirect()->route('marketplace.categories.index')->withSuccess('Category updated successfully');
    }

    public function destroy($id)
    {
        $category = MarketplaceCategory::findOrFail($id);

        if ($category->items()->count() > 0) {
            return response()->json([
                'status' => false,
                'message' => 'Cannot delete category with items'
            ]);
        }

        $category->delete();

        if (request()->ajax()) {
            return response()->json([
                'status' => true,
                'message' => 'Category deleted successfully'
            ]);
        }

        return redirect()->route('marketplace.categories.index')->withSuccess('Category deleted successfully');
    }
}
