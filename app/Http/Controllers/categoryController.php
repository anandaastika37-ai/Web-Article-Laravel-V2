<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Article;

class categoryController extends Controller
{
    public function getCategoryName (){
        $categories = Category::all();
        $allArticle = Article::where("status" , "=", "public")->latest()->paginate(10);
        return view('category' , compact('categories' , 'allArticle'));
    }

    public function selectCategory(){
        $categories = Category::all();
        return view('dashboard.form._form' , compact('categories'));
    }
}
