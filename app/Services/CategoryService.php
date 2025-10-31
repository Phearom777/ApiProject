<?php

namespace App\Services;

use App\Helpers\ApiResponse;
use App\Models\Category;

class CategoryService
{
    public function getAll()
    {
        return Category::orderByDesc('id')->get();;
    }
    public function getById($id)
    {
        return Category::find($id);
    }
    public function create(array $data)
    {
        return Category::create($data);
    }
    public function update($id, array $data)
    {
        $category = Category::find($id);
        if (!$category) {
            return false;
        }
        return  $category->update($data);;
    }
    public function delete($id){
        $category = Category::find($id);
        if(!$category){
            return false;
        }
        return $category->delete();
    }

}
