<?php
use Intervention\Image\Facades\Image;
?>
@foreach($data as $item)
    <?php
    $fileName = optional(optional($item)->file)->url;
    if(isset($width, $height) AND $fileName){
        \App\Libraries\FileManager::resize($item, $fileName, $width, $height);

    }
    if(! isset($width, $height)){
        $width = 0;
        $height = 0;
    }

    ?>
    <div class="col-xs-12 col-sm-4 col-lg-4 mp-post-col">
        <a class="mp-post" href="{{\App\Libraries\Helper::link($item)}}">
            <span class="mp-post__media blog_card">
                <img alt="{{$item->title}}" src="{{\App\Libraries\Helper::image(optional($item->file)->url, $width, $height)}}" width="{{$width ?: 400}}" height="{{$height ?: 225}}" loading="lazy">
            </span>
            <span class="mp-post__body">
                <{{$heading ?? 'h2'}} class="mp-post__title blog_title">{{$item->title}}</{{$heading ?? 'h2'}}>
                @if($item->summary)
                    <span class="mp-post__excerpt">{{\Illuminate\Support\Str::limit(strip_tags($item->summary), 120)}}</span>
                @endif
                <span class="mp-post__meta">
                    @if($item->publication_at)
                        <span><i class="far fa-calendar"></i>{{explode(' ', $item->publication_at)[0]}}</span>
                    @endif
                    <span><i class="far fa-comment"></i>{{sizeof($item->active_comments)}}</span>
                    <span class="mp-post__more">ادامه مطلب<i class="fas fa-arrow-left"></i></span>
                </span>
            </span>
        </a>
    </div>
@endforeach
