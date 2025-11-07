<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(){
        $news = News::orderBy('id', 'desc')->get();
        return view("Backend.News.index",compact("news"));
    }
    public function create(){
        return view("Backend.News.create");
    }
    public function store(Request $request){
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description'=> 'required',
        ]);
         // Handle file upload first
        if ($request->hasFile('image')) {
            $filename = date('y-m-d_H-i-s') . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('uploads/news'), $filename);
            $data['image'] = url('uploads/news/' . $filename);
        }
        $result = News::create($data);
        if($result){
            return redirect()->route('news.create')->with('success','News add successfully');
        }else{
            return redirect()->route('news.create')->with('error','faild to add News');
        }
    }
    public function edit($id)
    {
        $new = News::where('id', $id)->first();
        return view('backend.News.edit', compact('new'));
    }
     public function update(Request $request)
    {
         $data = $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description'=> 'required',
        ]);


        $id = $request->id; // Get the product ID from the request
        // Handle file upload first
        if ($request->hasFile('image')) {
            $filename = date('y-m-d_H-i-s') . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('uploads/news'), $filename);
            $data['image'] = url('uploads/news/' . $filename);
        } else {
            // If no new image is uploaded, keep the existing one
            $data['image'] = $request->no_edit_image;
        }

        // Update the product
        $result = News::where('id', $id)->update($data);
        if ($result) {
            return redirect()->route('news.index', $id)->with('success', 'News updated successfully.');
        }else {
            return redirect()->route('news.edit', $id)->with('error', 'Failed to update News.');
        }
    }
     public function destroy(Request $request){
         $id = $request->news_id;
        $delete = News::where('id', $id)->delete();
        if ($delete) {
            return redirect()->route('news.index')->with('success',  'News delete success');            
        }else { 
            return redirect()->route('news.index')->with('error',  'faild to delete  News');            
        }
    }

}
