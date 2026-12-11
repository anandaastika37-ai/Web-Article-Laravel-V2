<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Article extends Model
{
    protected $fillable = [
    'user_id',
    'headline',
    'subheadline',
    'lead',
    'reading_time',
    'body_content',
    'quote',
    'tags',
    'status',
    'category_id',
    'published_at',];

    use HasFactory;

    public function category(): BelongsTo{
        return $this->belongsTo(Category::class);
    }
}
