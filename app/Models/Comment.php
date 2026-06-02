<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

#[Fillable(['user_id', 'commentable_type', 'commentable_id', 'content'])]
class Comment extends Model
{
    /** @return MorphTo */
    public function commentable(): MorphTo
    {
        return $this->morphTo();
    }

    /** @return BelongsTo<User, Comment> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
