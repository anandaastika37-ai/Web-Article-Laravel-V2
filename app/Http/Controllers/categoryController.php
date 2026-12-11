<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Article;

class categoryController extends Controller
{
    public function getCategoryName (){
        $categories = Category::all();
        $allArticle = Article::all();
        return view('category' , compact('categories' , 'allArticle'));
    }

    public function selectCategory(){
        $categories = Category::all();
        return view('dashboard.form._form' , compact('categories'));
    }
}
