{{-- Save bar that stays at the bottom of a boxed panel form. $label, $cancel (url) --}}
@include('panel.part.form-styles')
<div class="box">
    <div class="panel-form__actions">
        <button type="submit" class="btn btn-primary"><i class="fa fa-check"></i> {{$label}}</button>
        <a href="{{$cancel}}" class="btn btn-default">انصراف</a>
    </div>
</div>
