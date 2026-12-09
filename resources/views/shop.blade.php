<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <title>فروشگاه {{$products->currentPage() > 1 ? '- صفحه '.$products->currentPage().' ' : ''}}| {{config('setting.brand.name')}}</title>
    <meta name="description" content="خرید انواع چراغ و قطعات روشنایی خودرو از فروشگاه {{config('setting.brand.name')}}؛ با فیلتر بر اساس خودرو، دسته‌بندی و قیمت، ضمانت اصالت کالا و ارسال سریع.">
    {{-- filtered lists are endless variations of this one page --}}
    @if($activeFilters->isNotEmpty())
        <meta name="robots" content="noindex, follow">
    @endif
    <link rel="canonical" href="{{$products->currentPage() > 1 && $activeFilters->isEmpty() ? $products->url($products->currentPage()) : route('shop')}}">
    @include('part.head')
    <link rel="stylesheet" href="{{asset('css/listing-2026.css?v=hl2')}}">
    <link rel="stylesheet" href="{{asset('css/shop-2026.css?v=1')}}">
    {!! $listSchema !!}
</head>
<body class="mp-plp-page mp-shop-page">
    @include('part.header')
<main class="mp-plp mp-shop">
    <nav class="mp-plp__crumbs">
        <ul class="breadcrumb padding_x_0">
            <li><a href="{{asset('/')}}">خانه</a></li>
            <li><a href="{{route('shop')}}">فروشگاه</a></li>
        </ul>
    </nav>

    {{-- ============ Shop header + search ============ --}}
    <section class="mp-plp__hero mp-search-hero">
        <div class="mp-plp__hero-text">
            <span class="mp-search-hero__kicker"><i class="fas fa-store"></i>همه محصولات {{config('setting.brand.name')}}</span>
            <h1 class="mp-plp__title">فروشگاه</h1>
        </div>
        <div class="mp-search mp-search-hero__form" role="search">
            <i class="fas fa-search mp-search__icon"></i>
            <input form="shopFilters" name="q" type="search" value="{{$f['q']}}" placeholder="جستجو در محصولات (نام، مدل یا خودرو)…" aria-label="جستجو در محصولات" autocomplete="off">
        </div>
    </section>

    <div class="mp-plp__layout has-sidebar">
        {{-- ============ Filters (a GET form: every filtered list has its own url) ============ --}}
        <form id="shopFilters" action="{{route('shop')}}" method="get" class="mp-shop__form">
            <aside class="mp-filter" id="product_side" aria-label="فیلترها">
                <div class="mp-filter__head">
                    <span class="mp-filter__heading"><i class="fas fa-sliders-h"></i>فیلترها</span>
                    @if($activeFilters->isNotEmpty())
                        <a class="mp-shop__reset" href="{{route('shop', $f['sort'] !== 'newest' ? ['sort' => $f['sort']] : [])}}">حذف همه</a>
                    @endif
                    <button type="button" class="mp-filter__close" onclick="show_side('product_side')" aria-label="بستن">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="mp-filter__body">
                    <details class="mp-filter__group" open>
                        <summary class="mp-filter__title">وضعیت کالا</summary>
                        <div class="mp-filter__options">
                            <label class="mp-check">
                                <input type="checkbox" name="available" value="1" {{$f['available'] ? 'checked' : ''}}>
                                <span class="mp-check__box"><i class="fas fa-check"></i></span>
                                <span class="mp-check__label">فقط کالاهای موجود</span>
                            </label>
                            <label class="mp-check">
                                <input type="checkbox" name="discount" value="1" {{$f['discount'] ? 'checked' : ''}}>
                                <span class="mp-check__box"><i class="fas fa-check"></i></span>
                                <span class="mp-check__label">فقط تخفیف‌دار</span>
                            </label>
                        </div>
                    </details>

                    @if($categories->isNotEmpty())
                        @php($chosenCategories = $f['categories']->pluck('id')->all())
                        <details class="mp-filter__group" open>
                            <summary class="mp-filter__title">دسته‌بندی</summary>
                            <div class="mp-filter__options">
                                @foreach($categories as $category)
                                    @include('part.shop-category', ['category' => $category, 'chosen' => $chosenCategories, 'depth' => 0])
                                @endforeach
                            </div>
                        </details>
                    @endif

                    @if($brands->isNotEmpty())
                        <details class="mp-filter__group" open>
                            <summary class="mp-filter__title">خودرو</summary>
                            <div class="mp-shop__fields">
                                <select name="brand" class="mp-shop__select" aria-label="برند خودرو" data-shop-brand>
                                    <option value="">همه برندها</option>
                                    @foreach($brands as $brand)
                                        <option value="{{$brand->id}}" {{optional($f['brand'])->id == $brand->id ? 'selected' : ''}}>{{$brand->name}}</option>
                                    @endforeach
                                </select>
                                {{-- the chosen brand's models; another brand's are filled in from data-models --}}
                                <select name="model" class="mp-shop__select" aria-label="مدل خودرو" data-shop-model {{$f['brand'] ? '' : 'disabled'}}
                                        data-models="{{$brands->mapWithKeys(function($brand){ return [$brand->id => $brand->models->map(function($model){ return [$model->id, $model->name]; })]; })->toJson(JSON_UNESCAPED_UNICODE)}}">
                                    <option value="">همه مدل‌ها</option>
                                    @foreach(optional($brands->firstWhere('id', optional($f['brand'])->id))->models ?? [] as $model)
                                        <option value="{{$model->id}}" {{optional($f['model'])->id == $model->id ? 'selected' : ''}}>{{$model->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </details>
                    @endif

                    <details class="mp-filter__group" open>
                        <summary class="mp-filter__title">محدوده قیمت (تومان)</summary>
                        <div class="mp-shop__fields mp-shop__price">
                            <input type="text" name="min" value="{{$f['min'] ? number_format($f['min']) : ''}}" inputmode="numeric" autocomplete="off" aria-label="حداقل قیمت"
                                   placeholder="از {{$priceRange->low ? number_format(floor($priceRange->low)) : ''}}" data-shop-money>
                            <input type="text" name="max" value="{{$f['max'] ? number_format($f['max']) : ''}}" inputmode="numeric" autocomplete="off" aria-label="حداکثر قیمت"
                                   placeholder="تا {{$priceRange->high ? number_format(ceil($priceRange->high)) : ''}}" data-shop-money>
                            <button type="submit" class="mp-shop__go" aria-label="اعمال قیمت"><i class="fas fa-check"></i></button>
                        </div>
                    </details>

                    @php($chosenValues = $f['values']->pluck('id')->all())
                    @foreach($attributes as $attribute)
                        <details class="mp-filter__group" open>
                            <summary class="mp-filter__title">{{$attribute->name}}</summary>
                            <div class="mp-filter__options">
                                @foreach($attribute->values as $value)
                                    <label class="mp-check">
                                        <input type="checkbox" name="value[]" value="{{$value->id}}" {{in_array($value->id, $chosenValues) ? 'checked' : ''}}>
                                        <span class="mp-check__box"><i class="fas fa-check"></i></span>
                                        @if($attribute->display == 'color' && $value->color)
                                            <span class="mp-shop__swatch" style="background: {{$value->color}}"></span>
                                        @endif
                                        <span class="mp-check__label">{{$value->value}}</span>
                                    </label>
                                @endforeach
                            </div>
                        </details>
                    @endforeach
                </div>
                <div class="mp-filter__foot">
                    <button type="submit" class="mp-filter__apply">مشاهده نتایج</button>
                </div>
            </aside>
            <div class="mp-filter-backdrop" onclick="show_side('product_side')"></div>
        </form>

        <div class="mp-plp__main">
            <div class="mp-plp__toolbar">
                <h2 class="mp-plp__toolbar-title"><i class="fas fa-th-large"></i>{{number_format($products->total())}} کالا</h2>
                <div class="mp-shop__tools">
                    <label class="mp-shop__sort">
                        <i class="fas fa-sort-amount-down"></i>
                        <span class="sr-only">مرتب‌سازی</span>
                        <select name="sort" form="shopFilters" data-shop-sort>
                            @foreach($sorts as $key => $label)
                                <option value="{{$key}}" {{$f['sort'] == $key ? 'selected' : ''}}>{{$label}}</option>
                            @endforeach
                        </select>
                    </label>
                    <button type="button" class="mp-plp__filter-btn" onclick="show_side('product_side')">
                        <i class="fas fa-sliders-h"></i>فیلترها
                        @if($activeFilters->isNotEmpty())<b class="mp-shop__badge">{{$activeFilters->count()}}</b>@endif
                    </button>
                </div>
            </div>

            @if($activeFilters->isNotEmpty())
                <div class="mp-shop__active" aria-label="فیلترهای انتخاب‌شده">
                    @foreach($activeFilters as $chip)
                        <a class="mp-shop__chip" href="{{$chip['url']}}" title="حذف این فیلتر">{{$chip['label']}}<i class="fas fa-times"></i></a>
                    @endforeach
                </div>
            @endif

            @if($products->total() > 0)
                <div class="mp-grid" id="carts">
                    @include('part.card', ['size' => 'col-xs-12 col-sm-4 col-lg-3', 'products' => $products])
                </div>
                <div class="mp-plp__paginate" id="paginate">
                    {{$products->links('part.pagination')}}
                </div>
            @else
                <div class="mp-empty">
                    <span class="mp-empty__icon"><i class="fas fa-box-open"></i></span>
                    <p>محصولی با این مشخصات پیدا نشد.</p>
                    @if($activeFilters->isNotEmpty())
                        <a href="{{route('shop')}}" class="mp-btn">حذف فیلترها و مشاهده همه محصولات</a>
                    @endif
                </div>
            @endif
        </div>
    </div>
</main>

@include('part.footer')
<script>
    (function () {
        var form = document.getElementById('shopFilters');
        var brand = form.querySelector('[data-shop-brand]'), model = form.querySelector('[data-shop-model]');
        // on wide screens the filters apply as soon as they change; on phones they wait for «مشاهده نتایج»
        var instant = window.matchMedia('(min-width: 992px)');

        function submit() {
            // leave empty fields and the default sort out of the url (the search box and sort are form fields too)
            var skipped = Array.prototype.filter.call(form.elements, function (el) {
                return el.name && !el.disabled && (el.value === '' || (el.name === 'sort' && el.value === 'newest'));
            });
            skipped.forEach(function (el) { el.disabled = true; });
            form.submit();
            // back to this page from the results: the fields work again
            window.addEventListener('pageshow', function () { skipped.forEach(function (el) { el.disabled = false; }); });
        }
        form.addEventListener('submit', function (e) { e.preventDefault(); submit(); });

        if (brand && model) {
            var models = JSON.parse(model.getAttribute('data-models') || '{}');
            brand.addEventListener('change', function () {
                model.length = 1; // keeps «همه مدل‌ها»
                (models[brand.value] || []).forEach(function (m) { model.add(new Option(m[1], m[0])); });
                model.disabled = !brand.value;
            });
        }

        form.addEventListener('change', function (e) {
            if (e.target.hasAttribute('data-shop-money')) return; // prices apply with Enter or the check button
            if (instant.matches) submit();
        });
        // sorting isn't a filter: it applies right away on every screen
        document.querySelector('[data-shop-sort]').addEventListener('change', submit);

        // 1250000 -> 1,250,000 while typing (persian digits too)
        form.querySelectorAll('[data-shop-money]').forEach(function (input) {
            input.addEventListener('input', function () {
                var digits = input.value.replace(/[۰-۹]/g, function (d) { return '۰۱۲۳۴۵۶۷۸۹'.indexOf(d); }).replace(/\D/g, '');
                input.value = digits.replace(/\B(?=(\d{3})+(?!\d))/g, ',');
            });
        });
    })();
</script>
</body>
</html>
