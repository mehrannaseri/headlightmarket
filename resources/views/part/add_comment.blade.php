<div class="col-xs-12 new_comment" id="new_comment">
    <span class="col-xs-12 span_instead_h4">نظر خود را ارسال کنید</span>
    <form action="" method="post" id="form_comment">
        <input type="hidden" name="parent" value="" id="parent">
        <input type="hidden" name="model_type" id="model_type" value="{{$model}}">
        <input type="hidden" name="model_id" id="model_id" value="{{$model_id}}">
        <div class="col-xs-12 col-md-6 form-group">
            <label for="email">ایمیل: (نمایش داده نمی شود)</label>
            <input type="email" class="form-control" id="email">
        </div>
        <div class="col-xs-12 col-md-6 form-group">
            <label for="name">نام:</label>
            <input type="text" class="form-control" id="name">
        </div>
        <div class="col-xs-12 form-group">
            <label for="comment">دیدگاه:</label>
            <textarea class="form-control" rows="5" id="comment"></textarea>
        </div>
        <div class="col-xs-12 form-group">
            <button type="button" id="send_comment" onclick="add_comment('{{asset('comment')}}')" class="btn custom_btn"><i class="fas fa-paper-plane"></i>ارسال</button>
        </div>
    </form>
</div>
