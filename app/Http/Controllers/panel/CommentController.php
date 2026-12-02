<?php

namespace App\Http\Controllers\panel;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function index()
    {
        $comments = Comment::with(['model', 'user'])
            ->where('email', '!=', 'info@@novinmarket.com')
            ->orWhereNull('email')->orderBy('status')->orderByDesc('created_at')->paginate(10);
        return view('panel.comment.index', compact('comments'));
    }

    public function store(Request $request)
    {
        $comment = Comment::find($request->comment);
        $comment->update(['status' => 1]);
        $admin = Auth::guard('admin')->user();
        $comment->replies()->create([
            'name' => $admin->name,
            'email' => 'info@@novinmarket.com',
            'model_type' => $comment->model_type,
            'model_id' => $comment->model_id,
            'explain' => $request->explain,
            'status' => 1
        ]);
        return back()->with('success', 'انجام شد');
    }

    public function active(Comment $comment)
    {
        $comment->update(['status' => 1]);
        return back()->with('success', 'نظر فعال شد و در سایت نمایش داده می شود');
    }

    public function deactive(Comment $comment)
    {
        $comment->update(['status' => 0]);
        return back()->with('success', 'نظر غیر فعال شد و در سایت نمایش داده نمی شود');
    }
}
