/**
 * Jalali (shamsi) date picker for the panel; any <input data-jdate> gets it.
 * The value is "1405/09/15" in latin digits (typed Persian digits and "1405-09-15" are read too).
 *   data-jdate-time          adds hour and minute: "1405/09/15 10:30"
 *   data-jdate-min="today"   days before today can't be picked
 */
(function () {
    'use strict';

    var MONTHS = ['فروردین', 'اردیبهشت', 'خرداد', 'تیر', 'مرداد', 'شهریور', 'مهر', 'آبان', 'آذر', 'دی', 'بهمن', 'اسفند'];
    var WEEK = ['ش', 'ی', 'د', 'س', 'چ', 'پ', 'ج'];

    /* ======================================================================
       Jalali <-> julian day number (the jalaali-js algorithm)
       ====================================================================== */
    var BREAKS = [-61, 9, 38, 199, 426, 686, 756, 818, 1111, 1181, 1210, 1635, 2060, 2097, 2192, 2262, 2324, 2394, 2456, 3178];

    function div(a, b) { return ~~(a / b); }
    function mod(a, b) { return a - ~~(a / b) * b; }

    function jalCal(jy) {
        var gy = jy + 621, leapJ = -14, jp = BREAKS[0], jump = 0, n, i;
        for (i = 1; i < BREAKS.length; i++) {
            jump = BREAKS[i] - jp;
            if (jy < BREAKS[i]) break;
            leapJ += div(jump, 33) * 8 + div(mod(jump, 33), 4);
            jp = BREAKS[i];
        }
        n = jy - jp;
        leapJ += div(n, 33) * 8 + div(mod(n, 33) + 3, 4);
        if (mod(jump, 33) === 4 && jump - n === 4) leapJ++;
        var leapG = div(gy, 4) - div((div(gy, 100) + 1) * 3, 4) - 150;
        if (jump - n < 6) n = n - jump + div(jump + 4, 33) * 33;
        var leap = mod(mod(n + 1, 33) - 1, 4);
        return {leap: leap === -1 ? 4 : leap, gy: gy, march: 20 + leapJ - leapG};
    }

    function g2d(gy, gm, gd) {
        var d = div((gy + div(gm - 8, 6) + 100100) * 1461, 4) + div(153 * mod(gm + 9, 12) + 2, 5) + gd - 34840408;
        return d - div(div(gy + 100100 + div(gm - 8, 6), 100) * 3, 4) + 752;
    }

    function d2gy(jdn) {
        var j = 4 * jdn + 139361631;
        j = j + div(div(4 * jdn + 183187720, 146097) * 3, 4) * 4 - 3908;
        var i = div(mod(j, 1461), 4) * 5 + 308, gm = mod(div(i, 153), 12) + 1;
        return div(j, 1461) - 100100 + div(8 - gm, 6);
    }

    function j2d(jy, jm, jd) {
        var r = jalCal(jy);
        return g2d(r.gy, 3, r.march) + (jm - 1) * 31 - div(jm, 7) * (jm - 7) + jd - 1;
    }

    function d2j(jdn) {
        var jy = d2gy(jdn) - 621, r = jalCal(jy), k = jdn - g2d(jy + 621, 3, r.march);
        if (k >= 0) {
            if (k <= 185) return {jy: jy, jm: 1 + div(k, 31), jd: mod(k, 31) + 1};
            k -= 186;
        } else {
            jy--;
            k += 179;
            if (r.leap === 1) k++;
        }
        return {jy: jy, jm: 7 + div(k, 30), jd: mod(k, 30) + 1};
    }

    function monthLength(jy, jm) {
        if (jm <= 6) return 31;
        if (jm <= 11) return 30;
        return jalCal(jy).leap === 0 ? 30 : 29;
    }

    /* ======================================================================
       Helpers
       ====================================================================== */
    function pad(n) { return (n < 10 ? '0' : '') + n; }
    function fa(s) { return String(s).replace(/\d/g, function (d) { return '۰۱۲۳۴۵۶۷۸۹'.charAt(d); }); }
    function latin(s) {
        return String(s).replace(/[۰-۹]/g, function (d) { return '۰۱۲۳۴۵۶۷۸۹'.indexOf(d); })
            .replace(/[٠-٩]/g, function (d) { return '٠١٢٣٤٥٦٧٨٩'.indexOf(d); });
    }

    function todayJdn() {
        var d = new Date();
        return g2d(d.getFullYear(), d.getMonth() + 1, d.getDate());
    }

    /** "1405/09/15 10:30" -> {jdn, h, i}; null when it isn't a real date. */
    function parse(value) {
        var m = latin(value || '').trim().match(/^(\d{4})[\/-](\d{1,2})[\/-](\d{1,2})(?:\s+(\d{1,2}):(\d{1,2}))?/);
        if (!m) return null;
        var jy = +m[1], jm = +m[2], jd = +m[3];
        if (jm < 1 || jm > 12 || jd < 1 || jd > monthLength(jy, jm)) return null;
        return {jdn: j2d(jy, jm, jd), h: m[4] ? Math.min(+m[4], 23) : null, i: m[5] ? Math.min(+m[5], 59) : null};
    }

    function format(jdn) {
        var j = d2j(jdn);
        return j.jy + '/' + pad(j.jm) + '/' + pad(j.jd);
    }

    /* ======================================================================
       The picker: one popup, moved to whichever input is being edited
       ====================================================================== */
    var Picker = {
        el: null,
        input: null,

        build: function () {
            var self = this;
            this.el = document.createElement('div');
            this.el.className = 'jdp';
            this.el.setAttribute('dir', 'rtl');
            // keep the focus in the input (and inside an open modal); the time fields still take it
            this.el.addEventListener('mousedown', function (e) {
                if (e.target.tagName !== 'INPUT') e.preventDefault();
            });
            this.el.addEventListener('click', function (e) {
                var b = e.target.closest('button');
                if (b && !b.disabled) self.act(b.dataset);
            });
            this.el.addEventListener('input', function (e) {
                if (e.target.hasAttribute('data-time')) self.write(self.selected);
            });
        },

        open: function (input) {
            if (this.input === input) return;
            if (!this.el) this.build();
            this.input = input;
            input.setAttribute('autocomplete', 'off');
            this.withTime = input.hasAttribute('data-jdate-time');
            this.minJdn = input.getAttribute('data-jdate-min') === 'today' ? todayJdn() : null;
            this.read();
            // inside a modal so the modal doesn't take the focus back from the time fields
            (input.closest('.modal') || document.body).appendChild(this.el);
            this.render();
            this.place();
        },

        close: function () {
            if (this.el && this.el.parentNode) this.el.parentNode.removeChild(this.el);
            this.input = null;
        },

        /** Takes the date (and time) from what's in the input. */
        read: function () {
            var v = parse(this.input.value), now = new Date();
            this.selected = v ? v.jdn : null;
            this.hour = v && v.h !== null ? v.h : now.getHours();
            this.minute = v && v.i !== null ? v.i : now.getMinutes();
            var j = d2j(this.selected || todayJdn());
            this.view = {jy: j.jy, jm: j.jm};
            this.mode = 'days';
        },

        write: function (jdn) {
            if (this.withTime) {
                var h = this.el.querySelector('[data-time=h]'), i = this.el.querySelector('[data-time=i]');
                this.hour = Math.min(Math.max(parseInt(latin(h.value), 10) || 0, 0), 23);
                this.minute = Math.min(Math.max(parseInt(latin(i.value), 10) || 0, 0), 59);
            }
            if (!jdn) return;
            this.selected = jdn;
            this.input.value = format(jdn) + (this.withTime ? ' ' + pad(this.hour) + ':' + pad(this.minute) : '');
            this.input.dispatchEvent(new Event('input', {bubbles: true}));
            this.input.dispatchEvent(new Event('change', {bubbles: true}));
        },

        act: function (d) {
            var v = this.view;
            if (d.nav) {
                var m = v.jy * 12 + (v.jm - 1) + (this.mode === 'months' ? 12 : 1) * d.nav;
                this.view = {jy: div(m, 12), jm: mod(m, 12) + 1};
            }
            else if (d.mode) this.mode = this.mode === 'days' ? 'months' : 'days';
            else if (d.month) {
                this.view = {jy: v.jy, jm: +d.month};
                this.mode = 'days';
            }
            else if (d.day) {
                this.write(+d.day);
                if (!this.withTime) return this.close();
            }
            else if (d.today) {
                this.write(todayJdn());
                if (!this.withTime) return this.close();
                this.read();
            }
            else if (d.clear) {
                this.input.value = '';
                this.input.dispatchEvent(new Event('input', {bubbles: true}));
                this.input.dispatchEvent(new Event('change', {bubbles: true}));
                return this.close();
            }
            else if (d.done) return this.close();
            this.render();
            this.place();
        },

        render: function () {
            var v = this.view, html = '', i;
            html += '<div class="jdp__head">'
                + '<button type="button" class="jdp__nav" data-nav="-1" title="قبلی">&rsaquo;</button>'
                + '<button type="button" class="jdp__title" data-mode="1">'
                + (this.mode === 'days' ? MONTHS[v.jm - 1] + ' ' : '') + fa(v.jy) + '</button>'
                + '<button type="button" class="jdp__nav" data-nav="1" title="بعدی">&lsaquo;</button>'
                + '</div>';

            if (this.mode === 'months') {
                var sel = this.selected ? d2j(this.selected) : null;
                html += '<div class="jdp__grid jdp__grid--months">';
                for (i = 1; i <= 12; i++) {
                    var on = sel && sel.jy === v.jy && sel.jm === i;
                    html += '<button type="button" class="jdp__month' + (on ? ' is-selected' : '') + '" data-month="' + i + '">' + MONTHS[i - 1] + '</button>';
                }
                html += '</div>';
            }
            else {
                var first = j2d(v.jy, v.jm, 1), days = monthLength(v.jy, v.jm), today = todayJdn();
                html += '<div class="jdp__grid">';
                WEEK.forEach(function (w) { html += '<span class="jdp__wd">' + w + '</span>'; });
                for (i = mod(first + 2, 7); i > 0; i--) html += '<span></span>'; // weeks start on Saturday
                for (i = 0; i < days; i++) {
                    var jdn = first + i, cls = 'jdp__day';
                    if (jdn === today) cls += ' is-today';
                    if (jdn === this.selected) cls += ' is-selected';
                    if (mod(jdn + 2, 7) === 6) cls += ' is-friday';
                    html += '<button type="button" class="' + cls + '" data-day="' + jdn + '"'
                        + (this.minJdn && jdn < this.minJdn ? ' disabled' : '') + '>' + fa(i + 1) + '</button>';
                }
                html += '</div>';
            }

            html += '<div class="jdp__foot">'
                + '<button type="button" class="jdp__link" data-today="1">امروز</button>';
            if (this.withTime)
                html += '<span class="jdp__time">'
                    + '<input type="text" inputmode="numeric" maxlength="2" data-time="h" value="' + pad(this.hour) + '" aria-label="ساعت">'
                    + ':<input type="text" inputmode="numeric" maxlength="2" data-time="i" value="' + pad(this.minute) + '" aria-label="دقیقه">'
                    + '</span>';
            html += '<button type="button" class="jdp__link jdp__clear" data-clear="1">پاک کردن</button>';
            if (this.withTime) html += '<button type="button" class="jdp__link jdp__done" data-done="1">تأیید</button>';
            html += '</div>';

            this.el.innerHTML = html;
        },

        /** Under the input (above it when there's no room), right edges lined up. */
        place: function () {
            if (!this.input) return;
            var r = this.input.getBoundingClientRect(), w = this.el.offsetWidth, h = this.el.offsetHeight;
            var top = r.bottom + 6;
            if (top + h > window.innerHeight - 8 && r.top - h - 6 > 8) top = r.top - h - 6;
            this.el.style.top = top + 'px';
            this.el.style.left = Math.max(8, Math.min(r.right - w, window.innerWidth - w - 8)) + 'px';
        }
    };

    /* ======================================================================
       Wiring: works for inputs added later too (modals, ajax)
       ====================================================================== */
    function isDateInput(el) { return el && el.matches && el.matches('input[data-jdate]'); }

    document.addEventListener('focusin', function (e) {
        if (isDateInput(e.target)) Picker.open(e.target);
        else if (Picker.input && !Picker.el.contains(e.target)) Picker.close();
    });
    document.addEventListener('click', function (e) {
        if (isDateInput(e.target)) Picker.open(e.target); // again after Escape or a pick
    });
    document.addEventListener('mousedown', function (e) {
        if (Picker.input && e.target !== Picker.input && !Picker.el.contains(e.target)) Picker.close();
    });
    // capture: Escape closes the picker, not the modal around it
    document.addEventListener('keydown', function (e) {
        if (!Picker.input) return;
        if (e.key === 'Escape') {
            e.stopPropagation();
            e.preventDefault();
            Picker.close();
        }
        else if ((e.key === 'Enter' || e.key === 'Tab') && e.target === Picker.input) Picker.close();
        else if (e.key === 'Enter' && Picker.el.contains(e.target)) {
            e.preventDefault(); // a time field: don't submit the form
            Picker.close();
        }
    }, true);
    // typing a date moves the calendar to it
    document.addEventListener('input', function (e) {
        if (e.target === Picker.input && e.isTrusted) {
            Picker.read();
            Picker.render();
        }
    });
    window.addEventListener('resize', function () { Picker.place(); });
    window.addEventListener('scroll', function () { Picker.place(); }, true);
    if (window.jQuery) jQuery(document).on('hide.bs.modal', function () { Picker.close(); });
})();
