<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $product=Product::get();
        return view('frontend.cart', compact('cart','product'));
    }
    public function add(Request $request, $id)
{
    $product = Product::findOrFail($id);

    $cart = session()->get('cart', []);

    if (isset($cart[$id])) {
        // If product exists, increase quantity
        $cart[$id]['quantity'] += $request->quantity;
    } else {
        // Add new product
        $cart[$id] = [
            'name' => $product->name,
            'price' => $product->sale_price,
            'quantity' => $request->quantity ?? 1,
            'size' => $product->size, // all available sizes
            'color' => $product->color, // all available colors
            'selected_size' => $request->size, // user chosen size
            'selected_color' => $request->color, // user chosen color
            'thumbnail' => $product->thumbnail,
        ];
    }

    session()->put('cart', $cart);

    return redirect()->route('cart.index')->with('success', 'Product added to cart!');
}
public function remove($id)
{
   $cart = session('cart', []);

    unset($cart[$id]);

    session(['cart' => $cart]);

    return back()->with('success', 'Product removed from cart.');
}
}
