<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;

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

    public function category(): BelongsTo{return $this->belongsTo(Category::class);}
    public function user(): BelongsTo{return $this->belongsTo(User::class);}
    public function likes(): HasMany{return $this->hasMany(Likes::class);}
    public function saves(): HasMany{return $this->hasMany(Saves::class);}
    public function comments(): HasMany{return $this->hasMany(Comments::class);}

    public function scopeWithEngagement($query)
{
    $mine = fn ($q) => $q->where('user_id', Auth::id());

    return $query->withExists(['likes as liked' => $mine, 'saves as saved' => $mine]);
}
}
