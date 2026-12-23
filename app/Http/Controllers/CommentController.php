<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comments;
use Illuminate\Http\Request;


class CommentController extends Controller{
    public function store(Request $request , Article $article){
        $data = $request->validate(['body' => 'required|string|max:300']);
        $article->comments()->create([
            'user_id' => $request->user()->id,
            'body_content' => $data['body']
        ]);
        return back();
    }

    public function destroy(Request $request ,  Comments $comments){
        abort_unless($comments->user_id == $request->user()->id , 403);
        $comments->delete();
        return back();
    }
}

