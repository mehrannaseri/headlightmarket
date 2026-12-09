{{--
    Upload-or-pick field for pictures (and videos), backed by the media library (js/panel-media.js).
    name      input name (default "images"); the value is the chosen file ids, comma separated
    inputId   input id (default: the name)
    multiple  several files (product gallery) or one
    preset    [width, height] of a file size: new uploads are fitted into it
    selected  file ids already chosen (array or "1,2,3")
    type      image | video | all
--}}
@php
    $mmName = $name ?? 'images';
    $mmMultiple = $multiple ?? false;
    $mmPreset = ! empty($preset) ? \App\Models\FileSize::where('width', $preset[0])->where('height', $preset[1])->first() : null;
    $mmSelected = old($mmName, $selected ?? []);
    $mmIds = collect(is_array($mmSelected) ? $mmSelected : explode(',', (string) $mmSelected))
        ->map(function ($id) { return (int) $id; })->filter()->unique()->values();
    $mmFiles = $mmIds->isEmpty() ? collect() : \App\Models\File::with('size')->whereIn('id', $mmIds)->get()
        ->sortBy(function ($file) use ($mmIds) { return $mmIds->search($file->id); })->values();
    $mmItems = $mmFiles->map(function ($file) { return \App\Libraries\FileManager::toJson($file); })->values();
@endphp
<div class="mm-picker {{$mmMultiple ? 'is-multiple' : ''}}" data-mm-picker data-multiple="{{$mmMultiple ? 1 : 0}}" data-type="{{$type ?? 'image'}}" data-size="{{optional($mmPreset)->id}}">
    <input type="hidden" name="{{$mmName}}" id="{{$inputId ?? $mmName}}" value="{{$mmItems->pluck('id')->implode(',')}}">
    <div class="mm-picker__list"></div>
    <div class="mm-picker__status text-muted"></div>
    <p class="mm-picker__hint">
        عکس جدید را همین‌جا آپلود کنید یا از کتابخانه انتخاب کنید؛ می‌توانید فایل را روی این بخش بکشید و رها کنید.
        @if($mmMultiple) با کشیدن تصویرها ترتیبشان را عوض کنید؛ اولی عکس اصلی است. @endif
        @if($mmPreset) عکس‌های جدید در اندازه‌ی {{$mmPreset->width}}×{{$mmPreset->height}} ذخیره می‌شوند. @endif
    </p>
    <script type="application/json" data-mm-selected>@json($mmItems)</script>
</div>

@once
    @include('panel.part.media-assets')
@endonce
