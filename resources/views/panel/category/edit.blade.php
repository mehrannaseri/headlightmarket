@extends('panel.part.master')

@section('css')
@stop

@section('content')
    <section class="content">
        <form action="{{asset('panel/categories/update/'.$category->id)}}" role="form" method="post" enctype="multipart/form-data">
            {{csrf_field()}}
            @include('panel.category.form', ['category' => $category])
        </form>
    </section>
@stop
