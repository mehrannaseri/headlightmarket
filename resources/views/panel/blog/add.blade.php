@extends('panel.part.master')

@section('css')
@stop

@section('content')
    <section class="content">
        <form action="{{asset('panel/blog/save')}}" role="form" method="post" enctype="multipart/form-data">
            {{csrf_field()}}
            @include('panel.blog.form')
        </form>
    </section>
@stop
@section('js')
<script>
    $(function () {
        CKEDITOR.replace('editor1');
    })
</script>
@stop
