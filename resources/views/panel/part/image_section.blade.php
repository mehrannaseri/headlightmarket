@foreach($files as $file)
    <div id="file{{$file->id}}" style="display:table" class="col-sm-3 col-xs-6 col-md-2 col-lg-1 text-center">
        <div title="click to copy"  onclick="copyUrl('{{$file->id}}')" onmouseout="outFunc('{{$file->id}}')" style="display:table;cursor:pointer">
            <input type="hidden" value="{{\App\Libraries\Helper::image($file->url)}}" id="file_{{$file->id}}" >
            <img style="display: table-row" src="{{\App\Libraries\Helper::image($file->url)}}" width="80" height="80">
            <span style="display: table-row">{{optional($file->size)->height.'*'.optional($file->size)->width}}</span>
        </div>
        <a onclick="removeFile('{{$file->id}}', {{$file->models_count}})" style="display:table;cursor:pointer; position: absolute;top: 5px;left: 26px;color: red; font-size: 22px">
            <i class="fa fa-remove"></i>
        </a>
    </div>
@endforeach
