<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\MarketplaceCategoryResource;
use App\Models\MarketplaceCategory;
use Illuminate\Http\Request;

class MarketplaceCategoryController extends Controller
{
    /**
     * Display a listing of active categories.
     */
    public function index()
    {
        $categories = MarketplaceCategory::active()
            ->ordered()
            ->get();

        return json_custom_response([
            'status' => true,
            'data' => MarketplaceCategoryResource::collection($categories),
        ]);
    }
}
