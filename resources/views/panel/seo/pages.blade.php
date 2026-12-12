@extends('panel.part.master')

@section('css')
    <style>
        .seo-title { max-width: 360px; }
        .seo-title small { display: block; color: #8a8f98; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    </style>
@stop

@section('content')
    <section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">سئو صفحه اصلی و صفحات ثابت</h3>
                </div>
                <div class="box-body table-responsive">
                    <p class="help-block">صفحاتی که مدل جداگانه ای ندارند (محصول، دسته و مقاله سئو خودشان را در فرم خودشان دارند). هر فیلدی که خالی بماند مقدار پیش فرض نمایش داده شده را می گیرد.</p>
                    <table class="table table-bordered table-hover">
                        <tr>
                            <th>صفحه</th>
                            <th>عنوان (title)</th>
                            <th>ایندکس گوگل</th>
                            <th>وضعیت</th>
                            <th></th>
                        </tr>
                        @foreach($pages as $key => $page)
                            @php
                                $metaTag = $metaTags->get($key);
                                $index = $metaTag && $metaTag->no_index !== null ? (int) $metaTag->no_index === 1 : $page['index'];
                            @endphp
                            <tr>
                                <td>
                                    <strong>{{$page['label']}}</strong>
                                    @if($page['path'])
                                        <br><a href="{{url($page['path'])}}" target="_blank" rel="noopener" dir="ltr"><small>{{urldecode($page['path'])}}</small></a>
                                    @endif
                                </td>
                                <td class="seo-title">
                                    {{ optional($metaTag)->title ?: $page['title'] }}
                                    <small>{{ optional($metaTag)->description ?: ($page['description'] ?: '—') }}</small>
                                </td>
                                <td>
                                    @if($index)
                                        <span class="label label-success">index</span>
                                    @else
                                        <span class="label label-warning">noindex</span>
                                    @endif
                                </td>
                                <td>
                                    @if($metaTag)
                                        <span class="label label-primary">سفارشی</span>
                                    @else
                                        <span class="label label-default">پیش فرض</span>
                                    @endif
                                </td>
                                <td><a href="{{asset('panel/setting/page/'.$key)}}" class="btn btn-info btn-xs"><i class="fa fa-edit"></i> ویرایش</a></td>
                            </tr>
                        @endforeach
                    </table>
                </div>
            </div>
        </div>
    </div>
    </section>
@stop
