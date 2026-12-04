<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('productCategory');

        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('description', 'like', '%' . $request->search . '%');
        }

        if ($request->categories) {
            $query->whereIn('product_category_id', $request->categories);
        }

        if ($request->min_price) {
            $query->where('discounted_price', '>=', $request->min_price);
        }

        if ($request->max_price) {
            $query->where('discounted_price', '<=', $request->max_price);
        }

        switch ($request->sort_by) {
            case 'price-asc':
                $query->orderBy('discounted_price', 'asc');
                break;
            case 'price-desc':
                $query->orderBy('discounted_price', 'desc');
                break;
            default:
                $query->orderBy('id', 'desc');
        }

        $products = $query->paginate(9);

        return response()->json($products);
    }
    public function productCategory()
    {
        return ProductCategory::select('id', 'name')->get();
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);

        // Example of related products by same category (optional)
        $related = Product::where('product_category_id', $product->product_category_id)
                          ->where('id', '!=', $id)
                          ->take(3)
                          ->get();

        return response()->json([
            'product' => $product,
            'relatedProducts' => $related
        ]);
    }
    public function getFeaturedProducts()
    {
        $cacheKey = 'featured_products';
        $cacheTime = 60; // in minutes
    
        $featuredProducts = Cache::remember($cacheKey, $cacheTime, function () {
            return Product::where('is_featured', true)->get();
        });
    
        return response()->json([
            'status' => true,
            'data' => $featuredProducts
        ]);
    }

}
