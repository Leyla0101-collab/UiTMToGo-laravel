<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\DataTables\MarketplaceItemDataTable;
use App\Models\MarketplaceItem;
use App\Models\MarketplaceCategory;

class MarketplaceItemController extends Controller
{
    public function index(MarketplaceItemDataTable $dataTable)
    {
        $pageTitle = 'Marketplace Items';
        $categories = MarketplaceCategory::where('status', 1)->orderBy('name')->get();

        return $dataTable->render('marketplace.items.index', compact('pageTitle', 'categories'));
    }

    public function show($id)
    {
        $pageTitle = 'Item Details';
        $item = MarketplaceItem::with(['user', 'category'])->findOrFail($id);

        return view('marketplace.items.show', compact('item', 'pageTitle'));
    }

    public function edit($id)
    {
        $pageTitle = 'Edit Item';
        $item = MarketplaceItem::findOrFail($id);

        return view('marketplace.items.edit', compact('item', 'pageTitle'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:active,sold,pending,inactive',
        ]);

        $item = MarketplaceItem::findOrFail($id);
        $item->update(['status' => $request->status]);

        return redirect()->route('marketplace.items.show', $id)->withSuccess('Item updated successfully');
    }

    public function destroy($id)
    {
        $item = MarketplaceItem::findOrFail($id);

        // Delete images from storage
        if ($item->images) {
            foreach ($item->images as $image) {
                \Storage::disk('public')->delete($image);
            }
        }

        $item->delete();

        if (request()->ajax()) {
            return response()->json([
                'status' => true,
                'message' => 'Item deleted successfully'
            ]);
        }

        return redirect()->route('marketplace.items.index')->withSuccess('Item deleted successfully');
    }
}
