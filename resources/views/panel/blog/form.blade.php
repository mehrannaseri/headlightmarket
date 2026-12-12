{{-- Blog form shared by "add" and "edit". $blog when editing; the page starts CKEditor on #editor1 --}}
@php $editing = isset($blog); @endphp
@include('panel.part.form-styles')
<div class="row panel-form">
    <div class="col-md-12">
        <div class="box box-primary">
            <div class="box-header with-border"><h3 class="box-title"><i class="fa fa-newspaper-o"></i>اطلاعات مقاله</h3></div>
            <div class="box-body">
                <div class="form-group">
                    <label for="blog_title">عنوان مقاله</label>
                    <input type="text" id="blog_title" name="title" value="{{old('title', $editing ? $blog->title : '')}}" class="form-control" required>
                </div>
                <div class="form-group" style="margin-bottom: 0">
                    <label>عکس مقاله</label>
                    @include('panel.part.media-picker', ['name' => 'images', 'selected' => $editing ? [optional($blog->file)->id] : []])
                </div>
            </div>
        </div>

        <div class="box">
            <div class="box-header with-border"><h3 class="box-title"><i class="fa fa-file-text"></i>متن مقاله</h3></div>
            <div class="box-body">
                <textarea id="editor1" name="detail" cols="40">{{old('detail', $editing ? $blog->detail : '')}}</textarea>
            </div>
        </div>

        @if($editing)
            @include('panel.part.seo-box', ['data' => $blog])
        @else
            @include('panel.part.seo-box', ['type' => App\Models\Blog::class])
        @endif

        @include('panel.part.form-actions', ['label' => $editing ? 'ذخیره تغییرات' : 'افزودن مقاله', 'cancel' => asset('panel/blog')])
    </div>
</div>
