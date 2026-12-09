{{-- Media library assets: config, the shared library modal, CSS and JS (once per page) --}}
@php
    $mmMax = \App\Libraries\FileManager::maxUploadBytes();
    $mmConfig = [
        'library' => url('panel/files/library'),
        'upload' => url('panel/files/upload'),
        'remove' => url('panel/files'),
        'sizes' => \App\Models\FileSize::orderBy('id')->get(['id', 'name', 'width', 'height']),
        'maxBytes' => $mmMax,
        'maxLabel' => $mmMax ? rtrim(rtrim(number_format($mmMax / 1048576, 1), '0'), '.').' مگابایت' : '',
    ];
@endphp
<link rel="stylesheet" href="{{asset('css/panel-media.css?v=3')}}">
<script type="application/json" id="mmConfig">@json($mmConfig)</script>
<div class="modal fade mm-modal" id="mmModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="بستن"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">انتخاب یا آپلود عکس</h4>
            </div>
            <div class="modal-body"><div data-mm-library></div></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-mm-confirm><i class="fa fa-check"></i> استفاده از فایل‌های انتخاب‌شده</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">انصراف</button>
                <span class="mm-count"></span>
            </div>
        </div>
    </div>
</div>
<script src="{{asset('js/panel-media.js?v=3')}}" defer></script>
