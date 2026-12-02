<?php
$list = \App\Libraries\Helper::breadcrumb($model);
?>

<ul class="breadcrumb padding_x_0">
    @foreach($list as $bread)
    <li><a href="{{$bread['link']}}">{{$bread['title']}}</a></li>
    @endforeach
</ul>
