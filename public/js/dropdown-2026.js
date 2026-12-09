// Styled dropdown for the storefront's <select>s (vehicle finder, product variant pickers).
// The native select stays in the page and keeps the value, its change events and the form data;
// this draws a button and a list over it. Options are re-read each time the list opens, and the
// button label follows the select's "change", "hl:refresh" (sent by js/variants.js) and option changes.
(function () {
    var SELECTOR = '.hl-select select, select[data-axis-input], select[data-hl-dropdown]';
    var uid = 0;

    function Dropdown(select) {
        var self = this;
        this.select = select;
        this.id = 'hl-dd-' + (++uid);

        this.root = document.createElement('div');
        this.root.className = 'hl-dd';
        select.parentNode.insertBefore(this.root, select);
        this.root.appendChild(select);
        select.classList.add('hl-dd__native');
        select.tabIndex = -1;
        select.setAttribute('aria-hidden', 'true');

        this.trigger = document.createElement('button');
        this.trigger.type = 'button';
        this.trigger.className = 'hl-dd__trigger';
        this.trigger.setAttribute('aria-haspopup', 'listbox');
        this.trigger.setAttribute('aria-expanded', 'false');
        this.trigger.setAttribute('aria-controls', this.id);
        this.trigger.innerHTML = '<span class="hl-dd__value"></span><i class="fas fa-chevron-down hl-dd__chevron" aria-hidden="true"></i>';
        this.root.appendChild(this.trigger);

        this.panel = document.createElement('div');
        this.panel.className = 'hl-dd__panel';
        this.panel.hidden = true;
        this.root.appendChild(this.panel);

        this.trigger.addEventListener('click', function () { self.isOpen() ? self.close() : self.open(); });
        this.trigger.addEventListener('keydown', function (e) {
            if (['ArrowDown', 'ArrowUp', 'Enter', ' '].indexOf(e.key) > -1) { e.preventDefault(); self.open(); }
        });
        select.addEventListener('change', function () { self.sync(); });
        select.addEventListener('hl:refresh', function () { self.sync(); });
        new MutationObserver(function () { self.sync(); if (self.isOpen()) self.renderList(); })
            .observe(select, {childList: true, subtree: true, characterData: true, attributes: true});
        this.sync();
    }

    Dropdown.prototype.isOpen = function () { return !this.panel.hidden; };

    Dropdown.prototype.options = function () {
        return Array.prototype.map.call(this.select.options, function (opt, index) {
            return {
                index: index,
                value: opt.value,
                label: opt.dataset.label || opt.textContent.trim(),
                soldout: opt.dataset.soldout === '1',
                disabled: opt.disabled,
                placeholder: opt.value === '',
                selected: opt.selected
            };
        });
    };

    /** Button label and state from the select. */
    Dropdown.prototype.sync = function () {
        var current = this.select.options[this.select.selectedIndex];
        var value = this.trigger.querySelector('.hl-dd__value');
        value.textContent = current ? (current.dataset.label || current.textContent.trim()) : '';
        this.trigger.classList.toggle('is-placeholder', !current || current.value === '');
        this.trigger.disabled = this.select.disabled;
        this.trigger.setAttribute('aria-label', (this.select.getAttribute('aria-label') || '') + ': ' + value.textContent);
        if (this.select.disabled && this.isOpen()) this.close();
    };

    Dropdown.prototype.renderList = function () {
        var self = this;
        var options = this.options();
        var long = options.length > 8;
        this.panel.innerHTML = '';
        if (long) {
            var search = document.createElement('input');
            search.type = 'search';
            search.className = 'hl-dd__search';
            search.placeholder = 'جستجو…';
            search.setAttribute('aria-label', 'جستجو در گزینه‌ها');
            this.panel.appendChild(search);
            search.addEventListener('input', function () { self.filter(search.value.trim()); });
            search.addEventListener('keydown', function (e) { self.keys(e); });
        }
        this.list = document.createElement('ul');
        this.list.className = 'hl-dd__list';
        this.list.id = this.id;
        this.list.setAttribute('role', 'listbox');
        this.list.tabIndex = -1;
        options.forEach(function (o) {
            var item = document.createElement('li');
            item.className = 'hl-dd__option' + (o.selected ? ' is-selected' : '') + (o.soldout ? ' is-soldout' : '') +
                (o.disabled ? ' is-disabled' : '') + (o.placeholder ? ' is-placeholder' : '');
            item.id = self.id + '-' + o.index;
            item.dataset.index = o.index;
            item.setAttribute('role', 'option');
            item.setAttribute('aria-selected', o.selected ? 'true' : 'false');
            if (o.disabled) item.setAttribute('aria-disabled', 'true');
            var label = document.createElement('span');
            label.className = 'hl-dd__label';
            label.textContent = o.label;
            item.appendChild(label);
            if (o.soldout) {
                var badge = document.createElement('span');
                badge.className = 'hl-dd__badge';
                badge.textContent = 'ناموجود';
                item.appendChild(badge);
            }
            var check = document.createElement('i');
            check.className = 'fas fa-check hl-dd__check';
            check.setAttribute('aria-hidden', 'true');
            item.appendChild(check);
            item.addEventListener('mousedown', function (e) { e.preventDefault(); });
            item.addEventListener('click', function () { if (!o.disabled) self.choose(o.index); });
            item.addEventListener('mousemove', function () { self.activate(item); });
            self.list.appendChild(item);
        });
        this.list.addEventListener('keydown', function (e) { self.keys(e); });
        this.panel.appendChild(this.list);
    };

    Dropdown.prototype.open = function () {
        if (this.select.disabled) return;
        var self = this;
        Dropdown.closeAll(this);
        this.renderList();
        this.panel.hidden = false;
        this.root.classList.add('is-open');
        this.trigger.setAttribute('aria-expanded', 'true');
        // open upwards when there is no room below
        var rect = this.trigger.getBoundingClientRect();
        this.root.classList.toggle('is-up', window.innerHeight - rect.bottom < Math.min(300, this.panel.offsetHeight + 16) && rect.top > window.innerHeight - rect.bottom);
        var selected = this.list.querySelector('.is-selected') || this.list.querySelector('.hl-dd__option:not(.is-disabled)');
        this.activate(selected);
        if (selected) selected.scrollIntoView({block: 'nearest'});
        var search = this.panel.querySelector('.hl-dd__search');
        (search && !('ontouchstart' in window) ? search : this.list).focus({preventScroll: true});
        this.outside = function (e) { if (!self.root.contains(e.target)) self.close(); };
        document.addEventListener('mousedown', this.outside);
        document.addEventListener('touchstart', this.outside, {passive: true});
    };

    Dropdown.prototype.close = function (focus) {
        if (!this.isOpen()) return;
        this.panel.hidden = true;
        this.root.classList.remove('is-open', 'is-up');
        this.trigger.setAttribute('aria-expanded', 'false');
        document.removeEventListener('mousedown', this.outside);
        document.removeEventListener('touchstart', this.outside);
        if (focus) this.trigger.focus();
    };

    Dropdown.prototype.choose = function (index) {
        if (this.select.selectedIndex !== index) {
            this.select.selectedIndex = index;
            this.select.dispatchEvent(new Event('change', {bubbles: true}));
        }
        this.sync();
        this.close(true);
    };

    Dropdown.prototype.activate = function (item) {
        if (!item) return;
        Array.prototype.forEach.call(this.list.children, function (li) { li.classList.toggle('is-active', li === item); });
        this.list.setAttribute('aria-activedescendant', item.id);
    };

    Dropdown.prototype.visible = function () {
        return Array.prototype.filter.call(this.list.children, function (li) { return !li.hidden && !li.classList.contains('is-disabled'); });
    };

    Dropdown.prototype.filter = function (term) {
        Array.prototype.forEach.call(this.list.children, function (li) {
            li.hidden = term !== '' && (li.classList.contains('is-placeholder') || li.textContent.indexOf(term) === -1);
        });
        this.activate(this.visible()[0]);
    };

    Dropdown.prototype.keys = function (e) {
        var items = this.visible();
        var active = this.list.querySelector('.is-active');
        var at = items.indexOf(active);
        if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
            e.preventDefault();
            var next = items[Math.max(0, Math.min(items.length - 1, at + (e.key === 'ArrowDown' ? 1 : -1)))];
            this.activate(next);
            if (next) next.scrollIntoView({block: 'nearest'});
        }
        else if (e.key === 'Enter') {
            e.preventDefault();
            if (active && !active.hidden) this.choose(+active.dataset.index);
        }
        else if (e.key === 'Escape') {
            e.preventDefault();
            this.close(true);
        }
        else if (e.key === 'Tab') {
            this.close();
        }
    };

    Dropdown.all = [];
    Dropdown.closeAll = function (except) {
        Dropdown.all.forEach(function (d) { if (d !== except) d.close(); });
    };

    document.querySelectorAll(SELECTOR).forEach(function (select) {
        if (select.multiple || select.closest('.hl-dd')) return;
        Dropdown.all.push(new Dropdown(select));
    });
})();
