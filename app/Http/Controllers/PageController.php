<?php

namespace App\Http\Controllers;

use App\Models\Advertise;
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
    public function category($slug){
        $category = Category::query()->where("slug",$slug)->first();
        $advertises = Advertise::query()->where("expiry_date",">=",today())->where("status",true)->get();
        return view('Frontend.category',compact('category','advertises'));
    }
}
