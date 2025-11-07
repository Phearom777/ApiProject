<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Colors;
use Illuminate\Http\Request;

class ColorController extends Controller
{
    public function index()
    {
          $colors = Colors::orderBy('id', 'desc')->get();
        return view('Backend.Color.index', compact('colors'));
    }
    public function create()
    {
        return view('Backend.Color.create');
    }
    public function store()
    {
        $data = request()->validate([
            'color_name' => 'required|string|max:255',
        ]);
        if (Colors::where('color_name', $data['color_name'])->exists()) {
            return redirect()->route('color.create')->with('error', 'Color already exists.');
        }

        Colors::create($data);
        return redirect()->route('color.create')->with('success', 'Color added successfully.');
    }
     public function edit($id)
    {
        $color = Colors::where('id', $id)->first();
        return view('backend.Color.edit', compact('color'));
    }
    public function update(Request $request)
    {
        $data = $request->validate([
            'color_name' => 'required',
        ]);
        $id=$request->id;

        if (Colors::where('color_name', $data['color_name'])->where('id', '!=', $id)->exists()) {
            return redirect()->route('color.edit', ['id' => $id])->with('error', 'Color already exists.');
        }
        
        $ressult=Colors::where('id', $id)->update($data);
        if ($ressult) {
            return redirect()->route('color.index')->with('success', 'Color updated successfully.');
        }else {
            echo "Failed to update color.";
        }
    }
     public function destroy(Request $request)
    {
        $id = $request->color_id;
        $delete = Colors::where('id', $id)->delete();
        if ($delete) {
            return redirect()->route('color.index')->with('success', 'Color deleted successfully.');
        } else {
            return redirect()->route('color.index')->with('error', 'Failed to delete color.');
        }
        
    }

    
}
