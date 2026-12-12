@extends('panel.part.master')

@section('css')
@stop

@section('content')
    <section class="content">
        <form action="{{asset('panel/categories/save')}}" role="form" method="post" enctype="multipart/form-data">
            {{csrf_field()}}
            @include('panel.category.form')
        </form>
    </section>
@stop
