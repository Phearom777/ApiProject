<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Categories;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
   public function index(Request $request)
{
    $categories = Categories::all();
    $query = Product::query();

    // 🔎 Filter by category name
    if ($request->has('cat')) {
        $category = Categories::where('category_name', $request->cat)->first();
        if ($category) {
            $query->where('cate_id', $category->id);
        }
    }
    

    // 💲 Filter by sale_price (only)
    if ($request->price == 'max') {
        $query->orderBy('sale_price', 'desc');
    } elseif ($request->price == 'min') {
        $query->orderBy('sale_price', 'asc');
    } else {
        // Default sort by newest if no price filter
        $query->orderBy('id', 'desc');
    }

    // 🏷️ Filter promotion (optional)
    if ($request->promotion == 'true') {
        $query->whereColumn('sale_price', '<', 'regular_price');
    }

    $products = $query->paginate(8);
    

    return view('Frontend.shop', compact('products', 'categories'));
}

}
