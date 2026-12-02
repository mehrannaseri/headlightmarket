@foreach($blogs as $hit)
    <a class="mp-post-mini horizontal_blog_card" href="{{\App\Libraries\Helper::link($hit)}}">
        <span class="mp-post-mini__img"><img alt="{{$hit->title}}" src="{{\App\Libraries\Helper::image(optional($hit->file)->url)}}" width="76" height="58" loading="lazy"></span>
        <span class="mp-post-mini__body">
            <h3>{{$hit->title}}</h3>
            <small>
                @if($hit->publication_at)<span><i class="far fa-calendar"></i>{{explode(' ', $hit->publication_at)[0]}}</span>@endif
                <span><i class="far fa-comment"></i>{{sizeof($hit->active_comments)}}</span>
            </small>
        </span>
    </a>
@endforeach
