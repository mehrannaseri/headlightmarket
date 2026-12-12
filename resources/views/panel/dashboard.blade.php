@extends('panel.part.master')

@section('css')
<style>
    .alert.order-reminder { margin-bottom: 16px; padding: 18px 20px; }
    .order-reminder strong { display: inline-block; margin-bottom: 8px; }
    .order-reminder p { margin-bottom: 12px; }
    .alert.order-reminder a.order-reminder__link,
    .alert.order-reminder a.order-reminder__link:visited {
        display: inline-block;
        padding: 8px 14px;
        border: 1px solid #17406d;
        border-radius: 6px;
        background: #fff;
        color: #17406d !important;
        font-weight: 700;
        text-decoration: none;
    }
    .alert.order-reminder a.order-reminder__link:hover,
    .alert.order-reminder a.order-reminder__link:focus {
        background: #17406d;
        color: #fff !important;
        text-decoration: underline;
    }
    .alert.order-reminder a.order-reminder__link:focus-visible {
        outline: 3px solid #17406d;
        outline-offset: 3px;
    }
</style>
@stop

@section('content')
    <section class="content-header">
        <h1>

            <small></small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="#"> </a></li>
            <li class="active"></li>
        </ol>
    </section>
<div class="row">
    <div class="col-xs-12">
        @include('panel.part.pending-orders', ['variant' => 'alert'])
        @include('panel.part.pending-buyer-comments', ['variant' => 'alert'])
    </div>

</div>
@stop
