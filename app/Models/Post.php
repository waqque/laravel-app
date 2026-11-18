<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'category_id',
        'user_id',
        'title',
        'content',
        'is_published',
        'views',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'views' => 'integer',
    ];

    // BelongsTo: пост принадлежит категории
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // BelongsTo: пост принадлежит автору
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // BelongsToMany: у поста может быть много тегов
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    // MorphMany: полиморфная связь комментариев
    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    // Query Scope: только опубликованные посты
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    // Query Scope: популярные посты (просмотров >= 50)
    public function scopePopular(Builder $query): Builder
    {
        return $query->where('views', '>=', 50);
    }
}
