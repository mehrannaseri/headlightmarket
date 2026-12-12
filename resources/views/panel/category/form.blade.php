{{-- Category form shared by "add" and "edit". $cats; $category when editing --}}
@php
    $editing = isset($category);
    $parentId = old('parent', $editing ? $category->parent_id : null);
@endphp
@include('panel.part.form-styles')
<div class="row panel-form">
    <div class="col-md-12">
        <div class="box box-primary">
            <div class="box-header with-border"><h3 class="box-title"><i class="fa fa-folder-open"></i>اطلاعات دسته بندی</h3></div>
            <div class="box-body">
                <div class="form-group">
                    <label for="cat_title">عنوان</label>
                    <input type="text" id="cat_title" name="title" value="{{old('title', $editing ? $category->title : '')}}" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="cat_parent">دسته والد</label>
                    <select id="cat_parent" name="parent" class="form-control">
                        <option value="">بدون والد (دسته اصلی)</option>
                        @foreach($cats as $cat)
                            @continue($editing && $cat->id == $category->id)
                            <option value="{{$cat->id}}" {{$parentId == $cat->id ? 'selected' : ''}}>{{$cat->title}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" style="margin-bottom: 0">
                    <label>عکس دسته بندی</label>
                    @include('panel.part.media-picker', ['name' => 'images', 'selected' => $editing ? [optional(optional($category->file)->data)->id] : []])
                </div>
            </div>
        </div>

        @if($editing)
            @include('panel.part.seo-box', ['data' => $category])
        @else
            @include('panel.part.seo-box', ['type' => App\Models\Category::class])
        @endif

        @include('panel.part.form-actions', ['label' => $editing ? 'ذخیره تغییرات' : 'افزودن دسته بندی', 'cancel' => asset('panel/categories')])
    </div>
</div>
