<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Article extends Model
{
    protected $fillable = ['headline' , 'subheadline' , 'lead' , 'body_content' , 'reading_time' , 'quote' , 'tags' , 'published_at'];

    use HasFactory;

    public function category(): BelongsTo{
        return $this->belongsTo(Category::class);
    }
}
