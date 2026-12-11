<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    // Menampilkan daftar artikel
    public function index()
    {
        $articles = Article::latest()->paginate(10);

        return view('dashboard.manage', compact('articles'));
    }

    // Menampilkan form tambah artikel
    public function create()
    {
        $categories = Category::all();

        return view('dashboard.form.create', compact('categories'));
    }

    // Menyimpan artikel baru
    public function store(Request $request)
    {
        $data = $this->validated($request);

        $data['user_id'] = Auth::id();
        $data['published_at'] = $data['status'] === 'public' ? now() : null;

        Article::create($data);

        return redirect()->route('dashboard.manage')
            ->with('success', 'Artikel Berhasil Ditambahkan');
    }

    // Menampilkan form edit artikel
    public function edit(Article $article)
    {
        $categories = Category::all();

        return view('dashboard.form.update', compact('categories', 'article'));
    }

    // Memperbarui artikel
    public function update(Request $request, Article $article)
    {
        $data = $this->validated($request);

        $article->update($data);

        return redirect()->route('dashboard.manage')
            ->with('success', 'Artikel Berhasil Diedit');
    }

    // Menghapus artikel
    public function destroy(Article $article)
    {
        $article->delete();

        return redirect()->route('dashboard.manage')
            ->with('success', 'Artikel Berhasil Dihapus');
    }

    // Validasi data artikel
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
