<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Category extends Model
{
    protected $fillable = ['name'];

    // HasMany: категория имеет много постов
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    // MorphMany: полиморфная связь для комментариев
    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable');
    }
}
