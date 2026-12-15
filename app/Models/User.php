<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['username', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]

class User extends Authenticatable
{
    use HasFactory, Notifiable;
    protected function casts(): array
    {
        return ['email_verified_at' => 'datetime','password' => 'hashed',];
    }
    public function article(): HasMany{return $this->hasMany(Article::class);}
    public function likes(): HasMany{return $this->hasMany(Likes::class);}
    public function saves(): HasMany{return $this->hasMany(Saves::class);}
    public function comments(): HasMany{return $this->hasMany(Comments::class);}
}
