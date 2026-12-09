{{-- The car models the product fits (vehicle finder on the home page): brand tabs, model checkboxes, search, chips --}}
@php
    $fitmentModels = array_map('intval', old('car_models', isset($product) ? $product->carModels->pluck('id')->all() : []));
    $fitmentBrand = optional($carBrands->first(function($brand) use ($fitmentModels){ return $brand->models->whereIn('id', $fitmentModels)->isNotEmpty(); }) ?? $carBrands->first())->id;
@endphp
<style>
    .fitment__toolbar { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; margin-bottom: 12px; }
    .fitment__toolbar input { max-width: 260px; }
    .fitment__count { font-weight: 600; }
    .fitment__body { display: flex; min-height: 220px; border: 1px solid #e3e6ea; border-radius: 6px; overflow: hidden; }
    .fitment__brands { flex: 0 0 170px; margin: 0; padding: 6px; list-style: none; border-left: 1px solid #e3e6ea; background: #f7f9fb; max-height: 340px; overflow-y: auto; }
    .fitment__brands button { display: flex; align-items: center; justify-content: space-between; width: 100%; padding: 8px 10px; border: 0; border-radius: 5px; background: transparent; text-align: right; }
    .fitment__brands button:hover { background: #eef2f6; }
    .fitment__brands button.is-active { background: #3c8dbc; color: #fff; }
    .fitment__brands .badge { background: #f39c12; }
    .fitment__models { flex: 1; padding: 10px 14px; max-height: 340px; overflow-y: auto; }
    .fitment__panel { display: none; }
    .fitment__panel.is-active, .fitment.is-searching .fitment__panel.has-match { display: block; }
    .fitment__panel-title { display: none; margin: 6px 0; font-weight: 600; color: #777; }
    .fitment.is-searching .fitment__panel-title { display: block; }
    .fitment.is-searching .fitment__all { display: none; }
    .fitment__all { display: block; margin: 0 0 8px; padding-bottom: 8px; border-bottom: 1px dashed #e3e6ea; }
    .fitment__grid { display: flex; flex-wrap: wrap; gap: 6px; }
    .fitment__model { display: inline-flex; align-items: center; gap: 6px; margin: 0; padding: 5px 11px; border: 1px solid #e3e6ea; border-radius: 16px; font-weight: normal; cursor: pointer; user-select: none; }
    .fitment__model:has(input:checked) { border-color: #3c8dbc; background: #eaf3fa; }
    .fitment__model.is-hidden { display: none; }
    .fitment__model input { margin: 0; }
    .fitment__selected { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 12px; }
    .fitment__chip { display: inline-flex; align-items: center; gap: 6px; padding: 3px 10px; border-radius: 14px; background: #222d32; color: #fff; font-size: 12px; }
    .fitment__chip button { padding: 0; border: 0; background: none; color: #f39c12; line-height: 1; }
    .fitment__empty { color: #999; font-size: 12px; }
    @media (max-width: 767px) { .fitment__body { flex-direction: column; } .fitment__brands { flex-basis: auto; display: flex; overflow-x: auto; border-left: 0; border-bottom: 1px solid #e3e6ea; } .fitment__brands button { white-space: nowrap; } }
</style>
<div class="fitment" data-fitment>
    <div class="fitment__toolbar">
        <input type="search" class="form-control input-sm" placeholder="جستجوی مدل، مثلا 206 یا پراید" data-fitment-search>
        <span class="fitment__count" data-fitment-count></span>
        <button type="button" class="btn btn-link btn-sm text-red" data-fitment-clear>پاک کردن همه</button>
        <a href="{{asset('panel/vehicles')}}" target="_blank" class="btn btn-link btn-sm">مدیریت برند و مدل ها</a>
    </div>
    <div class="fitment__body">
        <ul class="fitment__brands">
            @foreach($carBrands as $brand)
                <li>
                    <button type="button" data-brand="{{$brand->id}}" class="{{$brand->id == $fitmentBrand ? 'is-active' : ''}}">
                        <span>{{$brand->name}}</span>
                        <span class="badge" data-brand-count="{{$brand->id}}"></span>
                    </button>
                </li>
            @endforeach
        </ul>
        <div class="fitment__models">
            @forelse($carBrands as $brand)
                <div class="fitment__panel {{$brand->id == $fitmentBrand ? 'is-active' : ''}}" data-brand-panel="{{$brand->id}}">
                    <div class="fitment__panel-title">{{$brand->name}}</div>
                    <label class="fitment__all"><input type="checkbox" data-brand-all> همه ی مدل های {{$brand->name}}</label>
                    <div class="fitment__grid">
                        @foreach($brand->models as $model)
                            <label class="fitment__model">
                                <input type="checkbox" name="car_models[]" value="{{$model->id}}" data-label="{{$brand->name}} {{$model->name}}" {{in_array($model->id, $fitmentModels) ? 'checked' : ''}}>
                                {{$model->name}}{{$model->status ? '' : ' (غیرفعال)'}}
                            </label>
                        @endforeach
                    </div>
                </div>
            @empty
                <p class="text-muted">هنوز برند و مدلی ثبت نشده است؛ از منوی «برند و مدل خودرو» اضافه کنید.</p>
            @endforelse
        </div>
    </div>
    <div class="fitment__selected" data-fitment-selected></div>
    <p class="help-block">محصول در «جستجوی خودرو» صفحه اصلی و صفحه محصول برای این مدل ها نمایش داده می شود. برای قطعات عمومی (مثلا لامپ ها) همه ی مدل های سازگار را تیک بزنید.</p>
</div>
<script>
    (function () {
        var root = document.querySelector('[data-fitment]');
        if (!root) return;
        var boxes = [].slice.call(root.querySelectorAll('input[name="car_models[]"]'));
        var search = root.querySelector('[data-fitment-search]');

        function panel(id) { return root.querySelector('[data-brand-panel="' + id + '"]'); }
        function showBrand(id) {
            root.querySelectorAll('[data-brand]').forEach(function (b) { b.classList.toggle('is-active', b.dataset.brand === String(id)); });
            root.querySelectorAll('[data-brand-panel]').forEach(function (p) { p.classList.toggle('is-active', p.dataset.brandPanel === String(id)); });
        }
        function refresh() {
            var checked = boxes.filter(function (b) { return b.checked; });
            root.querySelector('[data-fitment-count]').textContent = checked.length ? checked.length + ' مدل انتخاب شده' : '';
            root.querySelectorAll('[data-brand-panel]').forEach(function (p) {
                var inside = [].slice.call(p.querySelectorAll('input[name="car_models[]"]'));
                var on = inside.filter(function (b) { return b.checked; }).length;
                root.querySelector('[data-brand-count="' + p.dataset.brandPanel + '"]').textContent = on || '';
                p.querySelector('[data-brand-all]').checked = inside.length > 0 && on === inside.length;
            });
            var list = root.querySelector('[data-fitment-selected]');
            list.innerHTML = '';
            if (!checked.length) {
                list.innerHTML = '<span class="fitment__empty">هنوز خودرویی انتخاب نشده است.</span>';
            }
            checked.forEach(function (b) {
                var chip = document.createElement('span');
                chip.className = 'fitment__chip';
                chip.textContent = b.dataset.label;
                var x = document.createElement('button');
                x.type = 'button';
                x.innerHTML = '&times;';
                x.title = 'حذف';
                x.addEventListener('click', function () { b.checked = false; refresh(); });
                chip.appendChild(x);
                list.appendChild(chip);
            });
        }

        root.querySelectorAll('[data-brand]').forEach(function (b) {
            b.addEventListener('click', function () { showBrand(b.dataset.brand); });
        });
        root.querySelectorAll('[data-brand-all]').forEach(function (all) {
            all.addEventListener('change', function () {
                all.closest('[data-brand-panel]').querySelectorAll('input[name="car_models[]"]').forEach(function (b) { b.checked = all.checked; });
                refresh();
            });
        });
        boxes.forEach(function (b) { b.addEventListener('change', refresh); });
        root.querySelector('[data-fitment-clear]').addEventListener('click', function () {
            boxes.forEach(function (b) { b.checked = false; });
            refresh();
        });
        // searching shows the matching models of every brand at once
        search.addEventListener('input', function () {
            var term = search.value.trim();
            root.classList.toggle('is-searching', term !== '');
            root.querySelectorAll('[data-brand-panel]').forEach(function (p) {
                var match = 0;
                p.querySelectorAll('.fitment__model').forEach(function (label) {
                    var hit = !term || label.textContent.indexOf(term) > -1 || label.querySelector('input').dataset.label.indexOf(term) > -1;
                    label.classList.toggle('is-hidden', !hit);
                    if (hit) match++;
                });
                p.classList.toggle('has-match', term !== '' && match > 0);
            });
        });
        search.addEventListener('keydown', function (e) { if (e.key === 'Enter') e.preventDefault(); });
        refresh();
    })();
</script>
