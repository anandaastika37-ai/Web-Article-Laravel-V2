<?php

namespace App\Http\Controllers;

use App\Models\Article;

class ExploreController  extends Controller{
    public function getPublicArticle(){
        $publicArticles = Article::where('status', '=' ,'public')->latest()->paginate(10)->onEachSide(1)->withQueryString();
        $hasArticles = $publicArticles->isNotEmpty();
        return view('explore' , compact('publicArticles' , 'hasArticles'));
    }
}
