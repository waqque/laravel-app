<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Comment extends Model
{
    protected $fillable = ['author_name', 'body', 'commentable_id', 'commentable_type'];

    // MorphTo: комментарий может принадлежать посту или категории
    public function commentable(): MorphTo
    {
        return $this->morphTo();
    }
}
