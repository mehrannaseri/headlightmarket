@extends('panel.part.master')

@section('css')
@stop

@section('content')
    <section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="box">
                <div class="box-body table-responsive">
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 10px">#</th>
                            <th>نام</th>
                            <th>ایمیل</th>
                            <th>کامنت روی</th>
                            <th>متن کامنت</th>
                            <th></th>
                        </tr>
                        @foreach($comments as $item)
                            <tr>
                                <td>{{$item->id}}</td>
                                <td>{{$item->user != null ? $item->user->name : $item->name}}</td>
                                <td>{{$item->email}}</td>
                                <td>{{$item->model instanceof \App\Models\Product ? $item->model->name : $item->model->title}}
                                </td>
                                <td><a href="javascript:void(0)" onclick="ShowComment('{{$item->id}}', '{{preg_replace( "/<br>|\n/", '<br>', $item->explain)}}')" class="btn-sm btn-default"><i class="fa fa-text-width"></i></a>
                                </td>
                                <td>
                                     @if($item->status == 1)
                                        <a href="{{asset('panel/comments/deactive/'.$item->id)}}" class="btn-sm btn-danger"><i class="fa fa-remove"></i></a>
                                    @else
                                        <a href="{{asset('panel/comments/active/'.$item->id)}}" class="btn-sm btn-success"><i class="fa fa-check"></i></a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </table>
                </div>
                <div class="box-footer clearfix">
                    {{$comments->links('pagination::bootstrap-4')}}
                </div>
            </div>
        </div>
    </div>
    </section>
    <div class="modal  fade" id="modal-comment">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title"></h4>
                </div>
                <div class="modal-body">
                    <p id="explain">
                    </p>
                    <button onclick="ShowReply()" class="btn btn-sm btn-info"> <i class="fa fa-reply"></i>پاسخ دادن</button>
                    <div style="display: none" id="reply_section">
                        <br>
                        <span>پاسخ دادن به معنی تایید این نظر است</span>
                        <form action="{{asset('panel/comments/reply')}}" method="post">
                            {{csrf_field()}}
                            <input type="hidden" name="comment" value="" id="comment_id" >
                            <div class="form-group">
                                <label for="exampleInputFile"></label>
                                <textarea name="explain" cols="50"></textarea>
                            </div>
                            <div class="form-group">
                                <button type="submit" class="btn btn-success pull-right">ذخیره</button>
                            </div>
                        </form>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">خروج</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
@stop
<!-- ./wrapper -->
@section('js')
<script>
    var ID = 0;
    function ShowComment(id, explain){
        ID = id;
        $("#explain").html('<pre>'+explain+'</pre>');
        $("#modal-comment").modal('show');
    }

    function ShowReply(){
        document.getElementById('comment_id').value = ID;
        $('#reply_section').slideToggle();
    }
</script>
@stop
