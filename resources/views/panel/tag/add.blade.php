@extends('panel.part.master')

@section('css')
@stop

@section('content')
    <section class="content">
        <form action="{{asset('panel/tags/new')}}" role="form" method="post" enctype="multipart/form-data">
            {{csrf_field()}}
            @include('panel.tag.form')
        </form>
    </section>
@stop

