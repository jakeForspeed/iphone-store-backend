<?php

namespace App\Http\Controllers\api\v1\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * ✅ Admin Product List (with pagination)
     */
    public function index(Request $request)
    {
        $products = Product::with(['variants', 'specs'])
            ->latest()
            ->paginate(10);

        return response()->json([
            'status' => true,
            'message' => 'Product list',
            'data' => ProductResource::collection($products),
            'meta' => [
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'per_page' => $products->perPage(),
                'total' => $products->total(),
            ]
        ]);
    }

    public function store(StoreProductRequest $request)
    {
        return response()->json($request->all());
    }

}
