{{-- Tag form shared by "add" and "edit". $tag when editing --}}
@php $editing = isset($tag); @endphp
@include('panel.part.form-styles')
<div class="row panel-form">
    <div class="col-md-12">
        <div class="box box-primary">
            <div class="box-header with-border"><h3 class="box-title"><i class="fa fa-tag"></i>اطلاعات تگ</h3></div>
            <div class="box-body">
                <div class="form-group" style="margin-bottom: 0">
                    <label for="tag_title">عنوان</label>
                    <input type="text" id="tag_title" name="title" value="{{old('title', $editing ? $tag->title : '')}}" class="form-control" required>
                </div>
            </div>
        </div>

        @if($editing)
            @include('panel.part.seo-box', ['data' => $tag])
        @else
            @include('panel.part.seo-box', ['type' => App\Models\Tag::class])
        @endif

        @include('panel.part.form-actions', ['label' => $editing ? 'ذخیره تغییرات' : 'افزودن تگ', 'cancel' => asset('panel/tags')])
    </div>
</div>
