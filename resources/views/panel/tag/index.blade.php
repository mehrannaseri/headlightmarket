@extends('panel.part.master')

@section('css')
@stop

@section('content')
    <section class="content">
        <div class="row">
        <div class="col-md-12">
            <div class="box">
                <h3>{{$title}}</h3>
                <form action="{{asset('panel/tags/add')}}" role="form" method="post" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <input type="hidden" name="id" value="{{$model->id}}">
                    <input type="hidden" name="model" value="{{get_class($model)}}">
                    <div class="box-body">
                        <div class="form-group">
                            @if($tags->isEmpty())
                                <p class="text-muted">هنوز برچسب فعالی تعریف نشده است. از <a href="{{asset('panel/tags/new')}}">افزودن برچسب</a> بسازید.</p>
                            @endif
                            @foreach($tags as $tag)
                                <div class="values col-sm-2">
                                    <label>
                                        <input name="tag[]" value="{{$tag->id}}" type="checkbox" {{(in_array($tag->id, $m_tags) ? 'checked' : '')}}>
                                        {{$tag->title}}
                                    </label>
                                </div>
                            @endforeach

                        </div>
                    </div>
                    <!-- /.box-body -->

                    <div class="box-footer">
                        <button type="submit" class="btn btn-primary">ارسال</button>
                   </div>
                </form>
            </div>
        </div>
    </div>
    </section>
@stop
<!-- ./wrapper -->
@section('js')
<script>
</script>
@stop
