<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(){
        $articles = Article::latest()->paginate(10);
        return view('dashboard.manage' , compact('articles'));
    }

    public function create(){
        return view('dashboard.form.create');
    }


    public function store(Request $request , Article  $article){
        $article->create($this->validated($request));

        return redirect()->route('dashboard.manage')
        ->with('success' , 'Produk Berhasil Ditambahkan');
    }

    public function edit(){
        return view('dashboard.form.update');
    }

    public function update(Request $request , Article $article){
        $article->update($this->validated($request));

        return redirect()->route('dashboard.manage')
        ->with('success' , 'Produk Berhasil Diedit');
    }
    public function delete(Article $article){
        $article->delete();

        return redirect()->route('dashboard.manage')
        ->with('success' , 'Product Berhasil Dihapus');
    }

    private function validated(Request $request): array{
        return $request->validate([
            'headline' => 'required|string|max:225',
            'subheadline' => 'required|string|max:225',
            'lead' => 'required|string|max:225',
            'reading_time' => 'required|integer',
            'body_content' => 'required|string|max:255',
            'quote' => 'nullable|string',
            'tags' => 'nullable|string',
            'published_at' => 'nullable|date',
        ]);
    }
}
