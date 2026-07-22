<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Support\Facades\View;

class PageController extends Controller
{
    public function __construct()
    {
        $categories = Category::query()->where("status", true)->get();
        View::share([
            "categories" => $categories
        ]);
    }

    public function home(){
        $articles = Article::query()->where("status",true)->take(3)->get();
        return view('Frontend.home',compact("articles"));
    }
}
