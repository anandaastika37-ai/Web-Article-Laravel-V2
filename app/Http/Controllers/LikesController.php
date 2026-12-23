<?php

namespace App\Http\Controllers;
use App\Models\Article;
use Illuminate\Http\Request;


class LikesController extends Controller{
    public function getLike(Request $request , Article $article){
        return response()->json([
            'active' => $article->likes()->where('user_id' , $request->user()->id)->exists(),
            'count' => $article->likes()->count()
        ]);
    }

    public function toggle(Request $request , Article $article){
        $userId = $request->user()->id;

        if( ! $article->likes()->where('user_id' , $userId)->delete()){
            $article->likes()->createOrFirst(['user_id' => $userId]);
        }

        return $this->getLike($request , $article);
    }
}
