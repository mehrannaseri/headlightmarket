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
        <div class="clearfix visible-sm-block"></div>
        <div class="col-md-3 col-sm-6 col-xs-12">
            <div class="info-box">
                <span class="info-box-icon bg-green"><i class="ion ion-ios-cart-outline"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">سهم سود شما در ماه {{ $month }}</span>
                    <span class="info-box-number">{{number_format($portion)}} تومان</span>
                </div>

            </div>

        </div>
        @if(auth()->guard('admin')->user()->hasFullAccess())
            @foreach($admins as $admin)
                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div class="info-box">
                        <span class="info-box-icon bg-green"><i class="ion ion-ios-cart-outline"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">سهم سود{{$admin->name}} در ماه {{ $month }}</span>
                            <span class="info-box-number">{{number_format($admin->portion)}} تومان</span>
                        </div>

                    </div>
                </div>
            @endforeach
        @endif
    </div>


    <div class="col-xs-12">
        <div class="clearfix visible-sm-block"></div>
        <span>نمودار درآمد ماهانه شما</span>
        <canvas id="myChart" style="width:100%;max-width:700px"></canvas>
    </div>



</div>
@stop
<!-- ./wrapper -->
@section('js')
<script>
    const xValues = '<?php echo json_encode($chart['xValues']); ?>';
    const data = '<?php echo json_encode($chart['data']); ?>';

    new Chart("myChart", {
        type: "line",
        data: {
            labels: JSON.parse(xValues),
            datasets: [{
                data: JSON.parse(data),
                borderColor: "green",
                fill: false
            }]
        },
        options: {
            legend: {display: false}
        }
    });
</script>
@stop
