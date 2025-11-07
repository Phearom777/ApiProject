<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;

class FnewsController extends Controller
{
    public function index(){
        $news = News::orderBy('id', 'desc')->get();
        return view("Frontend.news",compact("news"));
    }
    public function show($id)
    {
        $news = News::where('id', $id)->first();
        // dd($news);
        // Get related products in the same category (excluding current one)

        // $relateNews = News::inRandomOrder('id')->take(4)->get();

       
        return view('Frontend.news_detail', compact('news'));
    }
}
