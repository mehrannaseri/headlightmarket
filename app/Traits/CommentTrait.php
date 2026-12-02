<?php


namespace App\Traits;


use App\Models\Comment;

trait CommentTrait
{
    public function comments()
    {
        return $this->morphMany(Comment::class, 'model');
    }

    public function active_comments()
    {
        return $this->morphMany(Comment::class, 'model')
            ->where('parent_id', NULL)->where('status', 1);
    }
}
