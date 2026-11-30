<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Article;
use Illuminate\Http\Request;

class categoryController extends Controller
{
    public function getCategoryName (){
        $categories = Category::all();
        $allArticle = Article::all();
        return view('category' , compact('categories' , 'allArticle'));
    }
}
