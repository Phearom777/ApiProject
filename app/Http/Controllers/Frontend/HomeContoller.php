<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Banners;
use App\Models\Logos;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeContoller extends Controller
{
    public function index()
    {

       $newProducts = Product::orderBy('created_at', 'desc')
            ->take(8)
            ->get();
        $promotionProduct = Product::whereColumn('sale_price', '!=', 'regular_price')
            ->orderBy('created_at', 'desc')
            ->take(8)
            ->get();

        // Fetch popular products ordered by view count (assuming 'views' column exists)
        $popularproduct = Product::where('views', '>', 0)
            ->orderBy('views', 'desc')
            ->take(8)
            ->get();
        $banners = Banners::orderBy('id', 'desc')->get();
        
        return view('Frontend.home', compact( 'newProducts','promotionProduct','popularproduct','banners'));
    }
    public function show($id)
    {
    $products = Product::where('id', $id)->first();

        // Get related products in the same category (excluding current one)

        // $relatedProducts = Product::inRandomOrder('id')->take(4)->get();

        if ($products && $products->cate_id) {
            $relatedProducts = Product::where('cate_id', $products->cate_id)
                ->where('id', '!=', $products->id)
                ->inRandomOrder()
                ->take(4)
                ->get();
        } else {
            $relatedProducts = collect();
        }

        if ($products) {
            $products->increment('views');
        }
            
        return view('Frontend.product_detail', compact('products','relatedProducts'));
    }
    // logo
    public function logo(){
        $logoes = Logos::orderBy('created_at', 'desc')
            ->take(1)
            ->get();
      
        return view('Frontend.layout',compact('logoes'));

    }
    
  
    
    
    
}
