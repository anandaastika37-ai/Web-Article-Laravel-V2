<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Likes;
use App\Models\Saves;
use App\Models\Comments;
use Illuminate\Http\Request;

class LikesController extends Controller{
    public function getLike(Request $request , Article $article){
        return response()->json([
            'active' => $article->likes()->where('user_id' , $request->user()->id)->exists(),
            'count' => $article->likes()->count()
        ]);
    }
}
class SavesController extends Controller{

}
class CommentController extends Controller{

}
