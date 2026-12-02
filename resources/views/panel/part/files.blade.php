@foreach($files as $file)
    <div class="col-sm-1 text-center" style="display:table;">
        <input id="file{{$file->id}}" onchange="addTo(this, '{{$file->id}}')" type="{{$type}}" {{$id== $file->id ? 'checked' : ''}} name="file" style="position: absolute;top: 0;left: 18px;">
        <label for="file{{$file->id}}">
            <img style="display: table-row" src="{{\App\Libraries\Helper::image($file->url)}}" width="80" height="80">
            <span style="display: table-row">{{optional($file->size)->height.'*'.optional($file->size)->width}}</span>
        </label>
    </div>

@endforeach
