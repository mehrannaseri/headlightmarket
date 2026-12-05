{{-- Vehicle finder: brand -> model -> part type (the categories marked "in_finder"), filled by the view
     composer in AppServiceProvider. Optional: $selectedBrand, $selectedModel, $selectedCategory, $compact --}}
@php
    $selectedBrand = $selectedBrand ?? null;
    $selectedModel = $selectedModel ?? null;
    $selectedCategory = $selectedCategory ?? null;
    $selectedModels = optional($finderBrands->firstWhere('id', optional($selectedBrand)->id))->models ?? collect();
    $finderData = $finderBrands->map(function($brand){
        return ['id' => $brand->id, 'models' => $brand->models->map->only(['id', 'name'])->values()];
    })->values();
@endphp
<section class="hl-finder {{ ! empty($compact) ? 'hl-finder--compact' : '' }}" id="hlFinder" @if(empty($compact)) data-reveal @endif>
    @if(empty($compact))
        <div class="hl-finder__head">
            <span class="hl-finder__icon"><i class="fas fa-car-side"></i></span>
            <div>
                <h2 class="hl-finder__title">چراغ مخصوص خودروی خودت رو پیدا کن</h2>
                <p class="hl-finder__sub">برند، مدل و نوع قطعه رو انتخاب کن تا محصولات سازگار رو ببینی.</p>
            </div>
        </div>
    @endif

    <form class="hl-finder__form" action="{{route('finder')}}" method="get" data-hl-finder>
        <label class="hl-select">
            <span>برند خودرو</span>
            <select name="brand" data-hl-brand aria-label="برند خودرو">
                <option value="">انتخاب برند</option>
                @foreach($finderBrands as $brand)
                    <option value="{{$brand->id}}" {{optional($selectedBrand)->id == $brand->id ? 'selected' : ''}}>{{$brand->name}}</option>
                @endforeach
            </select>
        </label>
        <label class="hl-select">
            <span>مدل</span>
            <select name="model" data-hl-model aria-label="مدل خودرو" {{$selectedModels->isEmpty() ? 'disabled' : ''}}>
                <option value="">{{$selectedModels->isEmpty() ? 'ابتدا برند را انتخاب کنید' : 'همه مدل‌ها'}}</option>
                @foreach($selectedModels as $model)
                    <option value="{{$model->id}}" {{optional($selectedModel)->id == $model->id ? 'selected' : ''}}>{{$model->name}}</option>
                @endforeach
            </select>
        </label>
        <label class="hl-select">
            <span>نوع قطعه</span>
            <select name="category" data-hl-part aria-label="نوع قطعه">
                <option value="">همه قطعات</option>
                @foreach($finderCategories as $category)
                    <option value="{{$category->id}}" {{optional($selectedCategory)->id == $category->id ? 'selected' : ''}}>{{$category->title}}</option>
                @endforeach
            </select>
        </label>
        <button type="submit" class="mp-btn hl-finder__submit"><i class="fas fa-search"></i>جستجو</button>
    </form>

    @if(empty($compact) && $finderPopular->isNotEmpty())
        <div class="hl-finder__popular">
            <span class="hl-finder__label">خودروهای پرطرفدار</span>
            <div class="hl-chips">
                @foreach($finderPopular as $model)
                    <a class="hl-chip" href="{{route('finder', ['brand' => $model->car_brand_id, 'model' => $model->id])}}">{{$model->name}}</a>
                @endforeach
            </div>
        </div>
    @endif
    <script type="application/json" data-hl-vehicles>@json($finderData)</script>
</section>
