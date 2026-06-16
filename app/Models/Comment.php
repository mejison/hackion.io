<?php

namespace App\Models;

use App\Contracts\Commentable;
use BeyondCode\Comments\Traits\HasComments;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comment extends \BeyondCode\Comments\Comment implements Commentable
{
    use HasComments;

    protected $with = ['comments', 'author', 'commentable', 'commentator'];

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id')->withTrashed();
    }

    public function getCommentableNameAttribute(): string
    {
        return str(str($this->commentable_type)->explode('\\')->pop())->lower();
    }
}
