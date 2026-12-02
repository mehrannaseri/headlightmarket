@foreach($comments as $comment)
<div class="col-xs-12 padding_x_0 chat_item">
    <span class="user_name">{{$comment->user_id != NULL ? $comment->user->name : $comment->name}} </span><span class="chat_date">{{\Morilog\Jalali\Jalalian::fromDateTime($comment->created_at)->format('Y/m/d')}}</span>
    <div class="col-xs-12 content_box">
        <p>
            {{$comment->explain}}
       </p>
        <div class="custom_hr gray"></div>
        <div class="col-xs-12 padding_x_0">
            <button type="button" class="btn custom_btn blue pull-left reply_btn" onclick="newComment('{{$comment->id}}')"><i class="fas fa-reply"></i>پاسخ به نظر</button>
{{--            <button type="button" class="btn custom_btn blue pull-left"><i class="far fa-heart padding_x_0"></i>&nbsp;10</button>--}}
        </div>
    </div>
</div>
@foreach($comment->replies as $reply)
<div class="col-xs-12 chat_item reply">
    <span class="user_name">پاسخ {{$reply->user_id != NULL ? $reply->user->name : $reply->name}} </span><span class="chat_date">{{\Morilog\Jalali\Jalalian::fromDateTime($reply->created_at)->format('Y/m/d')}}</span>
    <div class="col-xs-12 content_box">
        <p>
            {{$reply->explain}}
        </p>
    </div>
</div>
@endforeach
@endforeach
