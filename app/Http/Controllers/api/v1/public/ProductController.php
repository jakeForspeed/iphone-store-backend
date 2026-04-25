<?php

namespace App\Http\Controllers\api\v1\public;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['variants', 'category'])
            ->active();

        // CATEGORY (slug-based)
        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // SEARCH
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                ->orWhere('brand', 'like', "%{$request->search}%");
            });
        }

        // VARIANT FILTER (merged = correct)
        if ($request->filled('min_price') || $request->filled('max_price') || $request->filled('storage')) {

            $query->whereHas('variants', function ($q) use ($request) {

                if ($request->min_price) {
                    $q->where('price', '>=', $request->min_price);
                }

                if ($request->max_price) {
                    $q->where('price', '<=', $request->max_price);
                }

                if ($request->storage) {
                    $q->where('storage', $request->storage);
                }

            });
        }

        $products = $query->latest()->paginate(10);

        return response()->json([
            'status' => true,
            'data' => ProductResource::collection($products),
            'meta' => [
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'per_page' => $products->perPage(),
                'total' => $products->total(),
            ]
        ]);
    }


    public function show(Product $product)
    {
        $product->load([
            'category',
            'variants',
            'specs',
            'images'
        ]);

        return response()->json([
            'status' => true,
            'data' => $product
        ]);
    }

    public function featured()
    {
        // Get category dynamically
        $iphoneCategory = Category::where('name', 'iPhone')->first();
        $accessoryCategories = Category::whereIn('name', ['Accessories', 'Chargers', 'Cables'])->pluck('id');

        $iphones = Product::with(['variants', 'category'])
            ->when($iphoneCategory, fn($q) => $q->where('category_id', $iphoneCategory->id))
            ->latest()
            ->take(6)
            ->get();

        $accessories = Product::with(['variants', 'category'])
            ->whereIn('category_id', $accessoryCategories)
            ->latest()
            ->take(6)
            ->get();

        return response()->json([
            'iphones' => ProductResource::collection($iphones),
            'accessories' => ProductResource::collection($accessories),
        ]);
    }
}
