<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class PageController extends Controller
{
    public function __construct()
    {
        $categories = Category::where("status",true)->get();
       View::share([
        "categories" => $categories
       ]);
    }

    public function home(){
        $article = Article::where("status",true)->first();
        return view('Frontend.home',compact("article"));
    }
}
