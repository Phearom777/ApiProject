<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Sizes;
use Illuminate\Http\Request;

class SizeController extends Controller
{
    public function index(){
        $sizes = Sizes::orderBy('id', 'desc')->get();
        return view('backend.Size.index', compact('sizes'));
    }
    public function create()
    {
        return view('Backend.Size.create');
    }
     public function store(Request $request){
        $data = $request->validate([
            'size_name' => 'required',
        ]);

        if (Sizes::where('size_name', $data['size_name'])->exists()) {
            return redirect()->route('size.create')->with('error', 'Size already exists.');
        }

        $result = Sizes::create($data);
        if ($result) {
            return redirect()->route('size.create')->with('success', 'Size created successfully.');
        } else {
            return redirect()->route('size.create')->with('error', 'Failed to create size.');
        }
    }
    
    public function edit($id)
    {
        $size = Sizes::where('id', $id)->first();
        return view('backend.Size.edit', compact('size'));
    }
    public function update(Request $request)
    {
        $data = $request->validate([
            'size_name' => 'required',
        ]);
        $id=$request->id;

        if (Sizes::where('size_name', $data['size_name'])->where('id', '!=', $id)->exists()) {
            return redirect()->route('edit', ['id' => $id])->with('error', 'Size already exists.');
        }
        

        $result=Sizes::where('id', $id)->update($data);
        if ($result) {
            return redirect()->route('size.index')->with('success', 'Size updated successfully.');
        }else {
            echo "Failed to update size.";
        }
    }
     public function destroy(Request $request)
    {
        $id = $request->size_id;
        $delete = Sizes::where('id', $id)->delete();
        if ($delete) {
            return redirect()->route('size.index')->with('success', 'Size deleted successfully.');
        } else {
            return redirect()->route('size.index')->with('error', 'Failed to delete size.');
        }
        
    }
}
