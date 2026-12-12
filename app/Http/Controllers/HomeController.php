<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function getArticle(){
        $articles = Article::where('status', 'public')->latest()->paginate(5);
        return view('home' , compact('articles'));
    }
}
