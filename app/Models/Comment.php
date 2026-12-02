<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class Comment extends Model
{
    protected $guarded = [];
    use SoftDeletes;
    public function model()
    {
        return $this->morphTo();
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function replies()
    {
        return $this->hasMany(Comment::class, 'parent_id');
    }

    public static function add($model, $request)
    {
        return $model->comments()->create([
            'parent_id' => $request->parent,
            'user_id' => Auth::guard('customer')->check() ? Auth::guard('customer')->id() : NULL,
            'name'    => $request->name != '' ? $request->name : 'ناشناس',
            'email' => $request->email,
            'explain' => $request->comment,
        ]);
    }
}
