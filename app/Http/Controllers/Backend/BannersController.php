<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Banners;
use Illuminate\Http\Request;

class BannersController extends Controller
{
     public function index(){
        $banners = Banners::orderBy('id', 'desc')->get();
        return view('Backend.Banner.index', compact('banners'));
    }
    public function create(){
        return view('Backend.Banner.create');
    }
     public function store(Request $request){
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        if ($request->hasFile('image')) {
            $filename = date('y-m-d_h-i-s') . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move('uploads/banner', $filename);
            $image['image'] = url('uploads/banner/' . $filename);
        }

        $result = Banners::create($image);
        if ($result) {
            return redirect()->route('banner.create')->with('success', 'Banner created successfully.');
        } else {
            return redirect()->route('banner.create')->with('error', 'Failed to create banner.');
        }
    }
    public function edit($id)
    {
        $banner = Banners::where('id', $id)->first();
        return view('Backend.Banner.edit', compact('banner'));
    }
     public function update(Request $request)
    {
        $id = $request->id;
       if ($request->hasFile('image')) {
            $filename = date('y-m-d_h-i-s') . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move('uploads/banner', $filename);
            $image['image'] = url('uploads/banner/' . $filename);
        } else {
            $image['image'] = $request->img_banner; // If no new file is uploaded, keep the existing banner
        }

        $result = Banners::where('id', $id)->update($image);
        if ($result) {
            return redirect()->route('banner.index')->with('success', 'banner updated successfully.');
        } else {
            return redirect()->route('banner.index')->with('error', 'Failed to update banner.');
        }
    }
     public function destroy(Request $request)
    {
        $id = $request->banner_id;
        $result = Banners::where('id', $id)->delete();
         if ($result) {
            return redirect()->route('banner.index')->with('success', 'banner Delete successfully.');
        } else {
            return redirect()->route('banner.index')->with('error', 'Failed to Delete banner.');
        }
        
    }

}
