<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use App\Models\NewsCategory;

class NewsController extends Controller
{
            public function show($slug)
      {
      $news = News::with('newsCategory', 'author')->where('slug', $slug)->firstOrFail();
      $newests = News::orderBy('created_at', 'desc')->take(4)->get();

      return view('pages.news.show', compact('news', 'newests'));
      }

      public function category($slug)
      {
            $category = NewsCategory::where('slug', $slug)->with('news')->firstOrFail();
            return view('pages.news.category', compact('category'));
      }


}
