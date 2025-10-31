<?php

namespace App\Services;

use App\Models\Product;

class ProductService
{
    public function getAll()
    {
        return  Product::with(['category', 'create_by', 'update_by'])->orderByDesc('id')->get();
    }
    public function getById($id)
    {
        return Product::find($id);
    }
    public function create(array $data)
    {
        return Product::create($data);
    }
    public function update($id, array $data)
    {
        $product = Product::find($id);
        if (!$product) {
            return false;
        }
        return  $product->update($data);;
    }
     public function delete($id){
        $product = Product::find($id);
        if(!$product)return false;
        
        return $product->delete();
    }
}
