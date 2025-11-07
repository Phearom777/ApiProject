<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Categories;
use App\Models\Colors;
use App\Models\Product;
use App\Models\Sizes;
use GuzzleHttp\Psr7\Request as Psr7Request;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
         $products = Product::with(['user', 'category'])
        ->orderBy('id', 'desc')
        ->get();
        return view('Backend.Product.index', compact('products'));
    }
    public function create()
    {
        $sizes=Sizes::all();
        $colors=Colors::all();
        $categories=Categories::all();
        return view('Backend.Product.create', compact('sizes', 'colors', 'categories'));
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
            'regular_price' => 'required|numeric|min:0',
            'sale_price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'cate_id' => 'required|exists:categories,id',
            'user_id' => 'required|exists:users,id',
            'color' =>'required',
            'size' => 'required',
        ]);
        $data['color']=implode(',', $request->color);
        $data['size']=implode(',', $request->size);

        // Handle file upload first
        if ($request->hasFile('thumbnail')) {
            $filename = date('y-m-d_H-i-s') . '_' . $request->file('thumbnail')->getClientOriginalName();
            $request->file('thumbnail')->move(public_path('uploads/product'), $filename);
            $data['thumbnail'] = url('uploads/product/' . $filename);
        }
        // Create the product
        $result=Product::create($data);
        if($result){
            return redirect()->route('product.create')->with('success', 'Product created successfully.');
        }else{
            return redirect()->route('product.create')->with('error', 'Failed to create product.');
        }
        // Attach many-to-many relationships     
    }   
    public function edit($id)
    {
        $product = Product::where('id', $id)->first();
        explode(',', $product->size);
        $sizes = Sizes::all();
        $colors = Colors::all();
        $categories = Categories::all();
        explode(',', $product->color);
        explode(',', $product->size);
        return view('Backend.Product.edit', compact('product', 'sizes', 'colors', 'categories'));
    }
    public function update(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
            'regular_price' => 'required|numeric|min:0',
            'sale_price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'cate_id' => 'required|exists:categories,id',
            'color' =>'required',
            'size' => 'required',
        ]);
        
        $data['color']=implode(',', $request->color);
        $data['size']=implode(',', $request->size);

        $id = $request->id; // Get the product ID from the request
        // Handle file upload first
        if ($request->hasFile('thumbnail')) {
            $filename = date('y-m-d_H-i-s') . '_' . $request->file('thumbnail')->getClientOriginalName();
            $request->file('thumbnail')->move(public_path('uploads/product'), $filename);
            $data['thumbnail'] = url('uploads/product/' . $filename);
        } else {
            // If no new thumbnail is uploaded, keep the existing one
            $data['thumbnail'] = $request->no_edit_thumbnail;
        }

        // Update the product
        $result = Product::where('id', $id)->update($data);
        if ($result) {
            return redirect()->route('product.index', $id)->with('success', 'Product updated successfully.');
        }else {
            return redirect()->route('product.edit', $id)->with('error', 'Failed to update product.');
        }
    }
    public function destroy(Request $request){
         $id = $request->product_id;
        $delete = Product::where('id', $id)->delete();
        if ($delete) {
            return redirect()->route('product.index')->with('success',  'prodcut delete success');            
        }else { 
            return redirect()->route('product.index')->with('error',  'faild to delete  product');            
        }
    }
};
