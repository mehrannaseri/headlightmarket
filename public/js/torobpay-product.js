(function () {
    var box = document.getElementById('torobpayProductOffer');
    if (!box) return;
    var requestId = 0;
    var format = new Intl.NumberFormat('fa-IR');
    async function refresh() {
        var current = ++requestId;
        box.hidden = true;
        var selected = document.querySelector('input[name="prices"]:checked');
        if (box.dataset.variable === '1' && !selected) return;
        var url = new URL(box.dataset.url, window.location.origin);
        if (selected) url.searchParams.set('variant', selected.value);
        try {
            var response = await fetch(url, {headers: {'Accept': 'application/json'}});
            if (!response.ok) return;
            var payload = await response.json();
            if (current !== requestId || !payload.offer) return;
            var offer = payload.offer;
            box.querySelector('.mp-product-installments__total').textContent = format.format(offer.total) + ' تومان';
            var list = box.querySelector('.mp-product-installments__list');
            list.textContent = '';
            offer.installments.forEach(function (amount, i) {
                var item = document.createElement('div');
                item.className = 'mp-product-installments__item';
                var label = document.createElement('span');
                label.className = 'mp-product-installments__label';
                label.textContent = ['قسط اول', 'قسط دوم', 'قسط سوم', 'قسط چهارم'][i];
                var value = document.createElement('strong');
                value.className = 'mp-product-installments__amount';
                value.textContent = format.format(amount);
                var unit = document.createElement('small');
                unit.textContent = 'تومان';
                value.appendChild(unit);
                item.appendChild(label);
                item.appendChild(value);
                list.appendChild(item);
            });
            box.hidden = false;
        } catch (error) { /* Keep the product checkout usable if the offer is unavailable. */ }
    }
    document.querySelectorAll('input[name="prices"]').forEach(function (input) {
        input.addEventListener('change', refresh);
    });
    refresh();
})();
