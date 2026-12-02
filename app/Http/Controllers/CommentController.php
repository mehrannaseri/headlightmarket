<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CommentController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required',
            'comment' => 'required',
        ],[
            'email.required' => 'برای ارسال نظر، باید ایمیل خود را وارد کنید',
            'comment.required' => 'متن دیدگاه خود را وارد کنید'
        ]);
        if($validator->fails()){
            return response()->json(['msg' => $validator->errors()->first(), 'class' => 'danger']);
        }
        $model = $request->model_type::find($request->model_id);
        if(! $model)
            return response()->json(['msg' => 'خطای ناشناخته', 'class' => 'danger']);
        Comment::add($model, $request);
        return response()->json(['msg' => 'دیدگاه شما ارسال شد', 'class' => 'success']);
    }
}
