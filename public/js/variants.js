// Product variant picker (see part/variant-picker.blade.php).
// Keeps #variantId pointing at the variant matching the chosen values, swaps the price,
// marks values that are sold out with the current selection, and fires "variantchange".
(function () {
    var root = document.querySelector('[data-variants]');
    if (!root) return;

    var variants = JSON.parse(root.querySelector('[data-variants-json]').textContent);
    var axes = [].slice.call(root.querySelectorAll('[data-axis]'));
    var input = document.getElementById('variantId');
    var priceBox = document.querySelector('[data-variant-price]');
    var axisOf = {};   // value id -> axis id
    var selected = {}; // axis id -> value id

    axes.forEach(function (axis) {
        options(axis).forEach(function (opt) { axisOf[valueOf(opt)] = axis.dataset.axis; });
    });

    function options(axis) {
        return [].slice.call(axis.querySelectorAll('[data-value], option'));
    }

    function valueOf(opt) {
        return parseInt(opt.dataset.value || opt.value, 10);
    }

    function matching(selection) {
        return variants.filter(function (variant) {
            return Object.keys(selection).every(function (axisId) {
                return variant.values.indexOf(selection[axisId]) !== -1;
            });
        });
    }

    function current() {
        return Object.keys(selected).length === axes.length ? matching(selected)[0] : undefined;
    }

    function choose(valueId) {
        selected[axisOf[valueId]] = valueId;
        var exact = current();
        if (exact && exact.quantity > 0) return render();

        // the combination does not exist or is sold out: switch the other values to the closest
        // variant that has this value, preferring one in stock
        var best = null, bestScore = -1;
        matching(pick(axisOf[valueId], valueId)).forEach(function (variant) {
            var score = (variant.quantity > 0 ? 100 : 0) + variant.values.filter(function (id) {
                return selected[axisOf[id]] === id;
            }).length;
            if (score > bestScore) { best = variant; bestScore = score; }
        });
        if (best) best.values.forEach(function (id) { selected[axisOf[id]] = id; });
        render();
    }

    function pick(axisId, valueId) {
        var selection = {};
        selection[axisId] = valueId;
        return selection;
    }

    function render() {
        axes.forEach(function (axis) {
            var axisId = axis.dataset.axis;
            options(axis).forEach(function (opt) {
                var valueId = valueOf(opt);
                var selection = Object.assign({}, selected);
                selection[axisId] = valueId;
                var found = matching(selection);
                var inStock = found.some(function (variant) { return variant.quantity > 0; });
                var isSelected = selected[axisId] === valueId;

                if (opt.tagName === 'OPTION') {
                    opt.selected = isSelected;
                    opt.dataset.soldout = inStock ? '' : '1';
                    opt.textContent = opt.dataset.label + (inStock ? '' : ' (ناموجود)');
                } else {
                    opt.classList.toggle('is-selected', isSelected);
                    opt.classList.toggle('is-soldout', !inStock);
                    opt.setAttribute('aria-checked', isSelected ? 'true' : 'false');
                }
                if (isSelected) axis.querySelector('[data-axis-selected]').textContent = opt.dataset.label;
            });
            // the styled dropdown (js/dropdown-2026.js) redraws from the select
            var select = axis.querySelector('select');
            if (select) select.dispatchEvent(new Event('hl:refresh'));
        });

        var variant = current();
        input.value = variant ? variant.id : '';
        if (priceBox) {
            priceBox.innerHTML = variant ? variant.price : '<span class="custom_label">قیمت : </span><span class="price_detail"> -- </span>';
        }
        if (typeof checkQuantity === 'function') {
            checkQuantity(variant ? variant.id : 0, variant ? variant.quantity : 0);
        }
        document.dispatchEvent(new CustomEvent('variantchange', {detail: {variant: variant || null}}));
    }

    root.addEventListener('click', function (event) {
        var opt = event.target.closest('[data-value]');
        if (opt) choose(valueOf(opt));
    });
    root.addEventListener('change', function (event) {
        if (event.target.matches('[data-axis-input]')) choose(parseInt(event.target.value, 10));
    });

    var initial = variants.filter(function (variant) { return String(variant.id) === input.value; })[0];
    if (initial) initial.values.forEach(function (id) { selected[axisOf[id]] = id; });
    render();
})();
