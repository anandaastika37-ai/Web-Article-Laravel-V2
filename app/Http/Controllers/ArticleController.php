<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::latest()->paginate(12);
        return view('dashboard.manage', compact('articles'));
    }

    public function show(Article $article){
        $article->load('user' , 'category');
        return view('detailArticle' , compact('article'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('dashboard.form.create', compact('categories'));
    }
    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = Auth::id();
        $data['published_at'] = $data['status'] === 'public' ? now() : null;
        Article::create($data);
        return redirect()->route('dashboard.manage')
            ->with('success', 'Artikel Berhasil Ditambahkan');
    }
    public function edit(Article $article)
    {
        $categories = Category::all();

        return view('dashboard.form.update', compact('categories', 'article'));
    }
    public function update(Request $request, Article $article)
    {
        $data = $this->validated($request);
        $article->update($data);
        return redirect()->route('dashboard.manage')
            ->with('success', 'Artikel Berhasil Diedit');
    }
    public function destroy(Article $article)
    {
        $article->delete();
        return redirect()->route('dashboard.manage')
            ->with('success', 'Artikel Berhasil Dihapus');
    }
    private function validated(Request $request): array
    {
        return $request->validate([
            'headline'       => 'required|string|max:225',
            'subheadline'    => 'required|string|max:225',
            'lead'           => 'required|string|max:225',
            'reading_time'   => 'required|integer',
            'body_content'   => 'required|string|max:255',
            'quote'          => 'nullable|string',
            'tags'           => 'nullable|string',
            'category_id'    => 'nullable|exists:categories,id',
            'status'         => 'required|in:public,draft',
            'published_at'   => 'nullable',
        ]);
    }
}
