@if(Session::has('success'))
    <div class="alert alert-success" role="alert">
        {!! \Illuminate\Support\Facades\Session::get('success') !!}
    </div>
@elseif(Session::has('warning'))
    <div class="alert alert-warning" role="alert">
        {!! \Illuminate\Support\Facades\Session::get('warning') !!}
    </div>
@elseif(Session::has('danger'))
    <div class="alert alert-danger" role="alert">
        {!! \Illuminate\Support\Facades\Session::get('danger') !!}
    </div>
@elseif($errors->any())
    <div class="alert alert-danger" role="alert">
        {!! implode('', $errors->all('<div style="color:red">:message</div>')) !!}
    </div>

@endif

