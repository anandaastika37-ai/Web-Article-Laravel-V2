<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;

class SavesController extends Controller{
    public function toggle(Request  $request , Article $article){
        $userId = $request->user()->id;
        $delete  = $article->saves()->where('user_id' , $userId)->delete();

        if (! $delete){
            $article->saves()->createOrFirst(['user_id' => $userId]);
        }

        return response()->json(['active' => !$delete]);
    }
}
