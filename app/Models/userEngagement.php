<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Likes extends Model
{
    public function user(): BelongsTo{
        return $this->belongsTo(User::class);
    }
    public function article(): BelongsTo{
        return $this->belongsTo(Article::class);
    }
}
class Saves extends Model
{
    public function user(): BelongsTo{
        return $this->belongsTo(User::class);
    }
    public function article(): BelongsTo{
        return $this->belongsTo(Article::class);
    }
}
class Comments extends Model
{
    protected $fillable = ['body_comment'];

    public function user(): BelongsTo{
        return $this->belongsTo(User::class);
    }
    public function article(): BelongsTo{
        return $this->belongsTo(Article::class);
    }

}
