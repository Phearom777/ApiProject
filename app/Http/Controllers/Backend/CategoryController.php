<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Categories;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(){
        $categories = Categories::orderBy('id', 'desc')->get();
        return view('backend.Category.index', compact('categories'));
    }
    public function create(){
        return view('backend.Category.create');
    }
    public function store(Request $request){
        $data = $request->validate([
            'category_name' => 'required',
        ]);

        if (Categories::where('category_name', $data['category_name'])->exists()) {
            return redirect()->route('category.create')->with('error', 'Category already exists.');
        }

        $ressult=Categories::create($data);
        if ($ressult) {
            return redirect()->route('category.create')->with('success', 'Category created successfully.');
        }else {
            return redirect()->route('category.create')->with('error', 'Failed to create category.');
        }
    }

    public function edit($id)
    {
        $category = Categories::where('id', $id)->first();
        return view('backend.Category.edit', compact('category'));
    }
    
    public function update(Request $request)
    {
        $data = $request->validate([
            'category_name' => 'required',
        ]);
        $id=$request->id;

        if (Categories::where('category_name', $data['category_name'])->where('id', '!=', $id)->exists()) {
            return redirect()->route('edit', ['id' => $id])->with('error', 'Category already exists.');
        }
        

        $ressult=Categories::where('id', $id)->update($data);
        if ($ressult) {
            return redirect()->route('category.index')->with('success', 'Category updated successfully.');
        }else {
            echo "Failed to update category.";
        }
    }
    public function destroy(Request $request)
    {
        $id = $request->category_id;
        $delete = Categories::where('id', $id)->delete();
        if ($delete) {
            return redirect()->route('category.index')->with('success', 'Category deleted successfully.');
        } else {
            return redirect()->route('category.index')->with('error', 'Failed to delete category.');
        }
        
    }
}
