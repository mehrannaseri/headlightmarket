/*
 * Panel media manager.
 * - [data-mm-picker]  an upload-or-pick field (panel/part/media-picker.blade.php): keeps a hidden input of
 *                     file ids, shows thumbnails (drag to reorder, first one is the main picture), and accepts
 *                     files dropped on it. "Add" opens the library modal.
 * - #mmModal          the library in a modal: upload new files or pick existing ones.
 * - [data-mm-manager] the same library on the files page, with copy-link and delete instead of picking.
 */
(function () {
    'use strict';

    var configEl = document.getElementById('mmConfig');
    if (!configEl) return;
    var config = JSON.parse(configEl.textContent);
    var EXT = {image: ['jpg', 'jpeg', 'png', 'webp', 'gif'], video: ['mp4', 'webm', 'mkv']};

    function token() {
        var meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.content : '';
    }
    function notify(message, type) {
        if (window.jQuery && jQuery.notify) jQuery.notify(message, type || 'success', {position: 'right'});
        else window.alert(message);
    }
    function el(tag, className, text) {
        var node = document.createElement(tag);
        if (className) node.className = className;
        if (text != null) node.textContent = text;
        return node;
    }
    function kindOf(file) {
        var ext = (file.name.split('.').pop() || '').toLowerCase();
        if (EXT.image.indexOf(ext) > -1) return 'image';
        if (EXT.video.indexOf(ext) > -1) return 'video';
        return null;
    }
    function accepts(type) {
        var list = type === 'all' ? EXT.image.concat(EXT.video) : EXT[type];
        return list.map(function (ext) { return '.' + ext; }).join(',');
    }
    /** Returns why the file can't be uploaded, or null. */
    function problem(file, type) {
        var kind = kindOf(file);
        if (!kind) return 'فرمت «' + file.name + '» پشتیبانی نمی‌شود';
        if (type !== 'all' && kind !== type) return '«' + file.name + '» ' + (type === 'image' ? 'عکس نیست' : 'فیلم نیست');
        if (config.maxBytes && file.size > config.maxBytes) return '«' + file.name + '» از سقف ' + config.maxLabel + ' سرور بزرگ‌تر است';
        return null;
    }
    function media(item) {
        if (item.type === 'video') {
            var video = el('video');
            video.src = item.url;
            video.muted = true;
            video.preload = 'metadata';
            return video;
        }
        var img = el('img');
        img.src = item.url;
        img.alt = item.alt || '';
        img.loading = 'lazy';
        return img;
    }

    /** POSTs one file; resolves with the saved items, rejects with a message. */
    function uploadOne(file, options, onProgress) {
        return new Promise(function (resolve, reject) {
            var form = new FormData();
            form.append('files[]', file);
            if (options.size) form.append('size', options.size);
            if (options.alt) form.append('alt', options.alt);
            var xhr = new XMLHttpRequest();
            xhr.open('POST', config.upload);
            xhr.setRequestHeader('X-CSRF-TOKEN', token());
            xhr.setRequestHeader('Accept', 'application/json');
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            xhr.upload.onprogress = function (e) { if (e.lengthComputable && onProgress) onProgress(e.loaded / e.total); };
            xhr.onload = function () {
                var data = null;
                try { data = JSON.parse(xhr.responseText); } catch (e) { /* not JSON */ }
                if (xhr.status >= 200 && xhr.status < 300 && data && data.items) return resolve(data.items);
                if (xhr.status === 413) return reject('حجم فایل از سقف سرور بیشتر است');
                if (xhr.status === 419) return reject('نشست منقضی شده؛ صفحه را دوباره بارگذاری کنید');
                if (data && data.errors) {
                    var first = Object.keys(data.errors)[0];
                    return reject(data.errors[first][0]);
                }
                reject((data && (data.msg || data.message)) || 'آپلود انجام نشد');
            };
            xhr.onerror = function () { reject('ارتباط با سرور برقرار نشد'); };
            xhr.send(form);
        });
    }

    /* ======================================================================
       Library: upload zone + grid (pick mode in the modal, manage mode on the files page)
       ====================================================================== */
    function Library(root, mode) {
        this.root = root;
        this.mode = mode;
        this.type = 'image';
        this.multiple = true;
        this.selected = [];
        this.page = 0;
        this.request = 0;
        this.onChange = function () {};
        this.build();
    }

    Library.prototype.build = function () {
        var self = this;
        var sizes = config.sizes.map(function (s) {
            return '<option value="' + s.id + '">' + s.name.replace(/</g, '&lt;') + ' (' + s.width + '×' + s.height + ')</option>';
        }).join('');
        this.root.classList.add('mm-lib');
        this.root.innerHTML =
            '<div class="mm-upload">' +
                '<label class="mm-drop" tabindex="0">' +
                    '<input type="file" multiple hidden>' +
                    '<i class="fa fa-cloud-upload"></i>' +
                    '<span><strong>فایل‌ها را اینجا رها کنید یا برای انتخاب کلیک کنید</strong>' +
                    '<small data-mm-formats></small></span>' +
                '</label>' +
                '<div class="mm-upload__opts">' +
                    '<label>اندازه عکس: <select class="form-control input-sm" data-mm-upload-size><option value="">اندازه اصلی (بدون تغییر)</option>' + sizes + '</select></label>' +
                    '<input type="text" class="form-control input-sm" placeholder="متن جایگزین (alt) — اختیاری" data-mm-alt>' +
                '</div>' +
                '<ul class="mm-progress"></ul>' +
            '</div>' +
            '<div class="mm-toolbar">' +
                '<input type="search" class="form-control input-sm" placeholder="جستجوی نام فایل…" data-mm-q>' +
                '<select class="form-control input-sm" data-mm-filter-size><option value="">همه اندازه‌ها</option><option value="none">اندازه اصلی</option>' + sizes + '</select>' +
                (this.mode === 'manage' ? '<div class="mm-tabs"><button type="button" data-type="image" class="is-active">عکس‌ها</button><button type="button" data-type="video">فیلم‌ها</button></div>' : '') +
            '</div>' +
            '<div class="mm-grid" data-mm-grid></div>' +
            '<div class="mm-empty" data-mm-empty hidden>فایلی پیدا نشد</div>' +
            '<button type="button" class="btn btn-default btn-block mm-more" data-mm-more hidden>نمایش بیشتر</button>';

        this.grid = this.root.querySelector('[data-mm-grid]');
        this.fileInput = this.root.querySelector('input[type=file]');
        this.uploadSize = this.root.querySelector('[data-mm-upload-size]');
        this.filterSize = this.root.querySelector('[data-mm-filter-size]');
        this.search = this.root.querySelector('[data-mm-q]');
        this.more = this.root.querySelector('[data-mm-more]');
        this.progress = this.root.querySelector('.mm-progress');

        var drop = this.root.querySelector('.mm-drop');
        drop.addEventListener('dragover', function (e) { e.preventDefault(); drop.classList.add('is-over'); });
        drop.addEventListener('dragleave', function () { drop.classList.remove('is-over'); });
        drop.addEventListener('drop', function (e) {
            e.preventDefault();
            drop.classList.remove('is-over');
            self.upload(e.dataTransfer.files);
        });
        drop.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); self.fileInput.click(); } });
        this.fileInput.addEventListener('change', function () {
            self.upload(self.fileInput.files);
            self.fileInput.value = '';
        });

        var timer;
        this.search.addEventListener('input', function () { clearTimeout(timer); timer = setTimeout(function () { self.reload(); }, 300); });
        this.search.addEventListener('keydown', function (e) { if (e.key === 'Enter') e.preventDefault(); });
        this.filterSize.addEventListener('change', function () { self.reload(); });
        this.more.addEventListener('click', function () { self.load(); });
        this.root.querySelectorAll('.mm-tabs button').forEach(function (tab) {
            tab.addEventListener('click', function () {
                self.root.querySelectorAll('.mm-tabs button').forEach(function (t) { t.classList.toggle('is-active', t === tab); });
                self.setType(tab.dataset.type);
                self.reload();
            });
        });
    };

    Library.prototype.setType = function (type) {
        this.type = type;
        this.fileInput.accept = accepts(type);
        var formats = type === 'video' ? 'mp4، webm، mkv' : (type === 'all' ? 'jpg، png، webp، gif، mp4' : 'jpg، png، webp، gif');
        this.root.querySelector('[data-mm-formats]').textContent = formats + (config.maxLabel ? ' — حداکثر ' + config.maxLabel + ' برای هر فایل' : '');
        this.uploadSize.closest('label').style.display = type === 'video' ? 'none' : '';
    };

    /** Pick mode: what the field allows and what it already holds. */
    Library.prototype.configure = function (options) {
        this.setType(options.type || 'image');
        this.multiple = !!options.multiple;
        this.selected = (options.selected || []).slice();
        this.uploadSize.value = options.size || '';
        this.reload();
        this.onChange();
    };

    Library.prototype.reload = function () {
        this.page = 0;
        this.grid.innerHTML = '';
        this.load();
    };

    Library.prototype.load = function () {
        var self = this;
        var request = ++this.request;
        var params = new URLSearchParams({type: this.type, page: this.page + 1, q: this.search.value.trim(), size: this.filterSize.value});
        this.more.hidden = true;
        fetch(config.library + '?' + params.toString(), {headers: {'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest'}, credentials: 'same-origin'})
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (request !== self.request) return;
                self.page++;
                data.items.forEach(function (item) { self.grid.appendChild(self.tile(item)); });
                self.more.hidden = !data.next;
                self.root.querySelector('[data-mm-empty]').hidden = self.grid.children.length > 0;
            })
            .catch(function () { notify('کتابخانه بارگذاری نشد', 'error'); });
    };

    Library.prototype.isSelected = function (id) {
        return this.selected.some(function (item) { return item.id === id; });
    };

    Library.prototype.tile = function (item) {
        var self = this;
        var tile = el('div', 'mm-tile' + (this.isSelected(item.id) ? ' is-selected' : ''));
        tile.dataset.id = item.id;
        tile.tabIndex = 0;
        var box = el('div', 'mm-tile__media');
        box.appendChild(media(item));
        if (item.type === 'video') box.appendChild(el('span', 'mm-tile__play')).innerHTML = '<i class="fa fa-play-circle"></i>';
        tile.appendChild(box);
        var meta = el('div', 'mm-tile__meta');
        meta.appendChild(el('span', 'mm-tile__name', item.name));
        meta.appendChild(el('span', 'mm-tile__size', item.size || 'اصلی'));
        tile.appendChild(meta);
        tile.title = item.name;

        if (this.mode === 'pick') {
            tile.appendChild(el('span', 'mm-tile__check')).innerHTML = '<i class="fa fa-check"></i>';
            var toggle = function () { self.toggle(item); };
            tile.addEventListener('click', toggle);
            tile.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); toggle(); } });
        }
        else {
            var actions = el('div', 'mm-tile__actions');
            actions.innerHTML = '<button type="button" data-mm-copy title="کپی لینک"><i class="fa fa-link"></i></button>' +
                '<button type="button" data-mm-delete title="حذف"><i class="fa fa-trash"></i></button>';
            actions.querySelector('[data-mm-copy]').addEventListener('click', function (e) { e.stopPropagation(); self.copy(item); });
            actions.querySelector('[data-mm-delete]').addEventListener('click', function (e) { e.stopPropagation(); self.remove(item, tile); });
            tile.appendChild(actions);
            tile.addEventListener('click', function () { window.open(item.url, '_blank'); });
        }
        return tile;
    };

    Library.prototype.toggle = function (item) {
        if (this.isSelected(item.id)) {
            this.selected = this.selected.filter(function (s) { return s.id !== item.id; });
        }
        else if (this.multiple) {
            this.selected.push(item);
        }
        else {
            this.selected = [item];
        }
        this.paintSelection();
        this.onChange();
    };

    Library.prototype.paintSelection = function () {
        var self = this;
        this.grid.querySelectorAll('.mm-tile').forEach(function (tile) {
            tile.classList.toggle('is-selected', self.isSelected(+tile.dataset.id));
        });
    };

    Library.prototype.copy = function (item) {
        var done = function () { notify('لینک کپی شد'); };
        if (navigator.clipboard && window.isSecureContext) navigator.clipboard.writeText(item.url).then(done);
        else window.prompt('لینک فایل را کپی کنید:', item.url);
    };

    Library.prototype.remove = function (item, tile) {
        if (!window.confirm('این فایل برای همیشه حذف شود؟')) return;
        fetch(config.remove + '/' + item.id, {method: 'DELETE', headers: {'X-CSRF-TOKEN': token(), 'Accept': 'application/json'}, credentials: 'same-origin'})
            .then(function (r) { return r.json().then(function (data) { return {ok: r.ok, data: data}; }); })
            .then(function (res) {
                notify(res.data.msg, res.ok ? 'success' : 'error');
                if (res.ok) tile.remove();
            })
            .catch(function () { notify('حذف انجام نشد', 'error'); });
    };

    /** Uploads the files one by one; resolves with the saved items. */
    Library.prototype.upload = function (fileList) {
        var self = this;
        var files = Array.prototype.slice.call(fileList || []);
        var options = {size: this.type === 'video' ? '' : this.uploadSize.value, alt: this.root.querySelector('[data-mm-alt]').value.trim()};
        var saved = [];
        var chain = Promise.resolve();
        files.forEach(function (file) {
            var row = el('li');
            row.appendChild(el('span', 'mm-progress__name', file.name));
            var bar = el('span', 'mm-progress__bar');
            var fill = el('i');
            bar.appendChild(fill);
            row.appendChild(bar);
            var status = el('span', 'mm-progress__status', '');
            row.appendChild(status);
            self.progress.appendChild(row);

            var issue = problem(file, self.type);
            if (issue) {
                row.classList.add('is-error');
                status.textContent = issue;
                return;
            }
            chain = chain.then(function () {
                return uploadOne(file, options, function (p) { fill.style.width = Math.round(p * 100) + '%'; })
                    .then(function (items) {
                        row.classList.add('is-done');
                        fill.style.width = '100%';
                        status.textContent = 'آپلود شد';
                        setTimeout(function () { row.remove(); }, 2500);
                        items.forEach(function (item) {
                            saved.push(item);
                            var tile = self.tile(item);
                            tile.classList.add('is-new');
                            self.grid.insertBefore(tile, self.grid.firstChild);
                            if (self.mode === 'pick' && !self.isSelected(item.id)) self.toggle(item);
                        });
                        self.root.querySelector('[data-mm-empty]').hidden = true;
                    })
                    .catch(function (message) {
                        row.classList.add('is-error');
                        status.textContent = message;
                    });
            });
        });
        return chain.then(function () { return saved; });
    };

    /* ======================================================================
       The library modal, shared by every field on the page
       ====================================================================== */
    var Modal = {
        el: null,
        library: null,
        field: null,
        init: function () {
            if (this.el) return;
            var self = this;
            this.el = document.getElementById('mmModal');
            document.body.appendChild(this.el); // out of the form it was rendered in
            this.library = new Library(this.el.querySelector('[data-mm-library]'), 'pick');
            this.count = this.el.querySelector('.mm-count');
            this.confirm = this.el.querySelector('[data-mm-confirm]');
            this.library.onChange = function () {
                var n = self.library.selected.length;
                self.count.textContent = n ? n + ' فایل انتخاب شده' : 'فایلی انتخاب نشده';
            };
            this.confirm.addEventListener('click', function () {
                if (self.field) self.field.set(self.library.selected.slice());
                jQuery(self.el).modal('hide');
            });
            jQuery(this.el).on('hidden.bs.modal', function () {
                if (document.querySelector('.modal.in')) document.body.classList.add('modal-open');
            });
        },
        open: function (field) {
            this.init();
            this.field = field;
            this.el.querySelector('.modal-title').textContent = field.multiple ? 'انتخاب یا آپلود عکس‌ها' : 'انتخاب یا آپلود عکس';
            this.library.configure({type: field.type, multiple: field.multiple, size: field.size, selected: field.items});
            jQuery(this.el).modal('show');
            this.raise();
        },
        /** Opened over another modal (e.g. the product list's image modal): this one and its backdrop go on top of it. */
        raise: function () {
            var self = this, top = 0;
            document.querySelectorAll('.modal.in').forEach(function (modal) {
                if (modal !== self.el) top = Math.max(top, parseInt(getComputedStyle(modal).zIndex, 10) || 0);
            });
            this.el.style.zIndex = top ? top + 10 : '';
            var backdrop = (jQuery(this.el).data('bs.modal') || {}).$backdrop;
            if (top && backdrop) backdrop.css('z-index', top + 5);
        }
    };

    /* ======================================================================
       Field
       ====================================================================== */
    function Field(root) {
        this.root = root;
        this.input = root.querySelector('input[type=hidden]');
        this.list = root.querySelector('.mm-picker__list');
        this.status = root.querySelector('.mm-picker__status');
        this.multiple = root.dataset.multiple === '1';
        this.type = root.dataset.type || 'image';
        this.size = root.dataset.size || '';
        this.items = JSON.parse(root.querySelector('[data-mm-selected]').textContent || '[]');
        this.bindDrop();
        this.render();
    }

    Field.prototype.set = function (items) {
        this.items = this.multiple ? items : items.slice(-1);
        this.input.value = this.items.map(function (item) { return item.id; }).join(',');
        this.input.dispatchEvent(new Event('change', {bubbles: true}));
        this.render();
    };

    Field.prototype.render = function () {
        var self = this;
        this.list.innerHTML = '';
        this.items.forEach(function (item, index) {
            var thumb = el('div', 'mm-thumb');
            thumb.title = item.name;
            thumb.appendChild(media(item));
            if (self.multiple && index === 0 && self.items.length > 1) thumb.appendChild(el('span', 'mm-thumb__main', 'اصلی'));
            var remove = el('button', 'mm-thumb__remove');
            remove.type = 'button';
            remove.title = 'حذف از این فرم';
            remove.innerHTML = '&times;';
            remove.addEventListener('click', function () {
                self.set(self.items.filter(function (i) { return i.id !== item.id; }));
            });
            thumb.appendChild(remove);
            if (self.multiple) self.sortable(thumb, index);
            self.list.appendChild(thumb);
        });
        if (this.multiple || !this.items.length) {
            var add = el('button', 'mm-add');
            add.type = 'button';
            add.innerHTML = '<i class="fa fa-plus-circle"></i><span>' + (this.items.length ? 'افزودن' : 'آپلود یا انتخاب') + '<br>' + (this.type === 'video' ? 'فیلم' : 'عکس') + '</span>';
            add.addEventListener('click', function () { Modal.open(self); });
            this.list.appendChild(add);
        }
        else {
            // single picture: clicking it opens the library to replace it
            this.list.firstChild.addEventListener('click', function (e) {
                if (!e.target.closest('.mm-thumb__remove')) Modal.open(self);
            });
            this.list.firstChild.style.cursor = 'pointer';
        }
    };

    /** Drag thumbnails to change the order (the first one is the product's main picture). */
    Field.prototype.sortable = function (thumb, index) {
        var self = this;
        thumb.draggable = true;
        thumb.addEventListener('dragstart', function (e) {
            self.dragging = index;
            thumb.classList.add('is-dragging');
            e.dataTransfer.effectAllowed = 'move';
            e.dataTransfer.setData('text/plain', String(index));
        });
        thumb.addEventListener('dragend', function () { thumb.classList.remove('is-dragging'); self.dragging = null; });
        thumb.addEventListener('dragover', function (e) {
            if (self.dragging == null) return;
            e.preventDefault();
            thumb.classList.add('is-over');
        });
        thumb.addEventListener('dragleave', function () { thumb.classList.remove('is-over'); });
        thumb.addEventListener('drop', function (e) {
            if (self.dragging == null) return;
            e.preventDefault();
            e.stopPropagation();
            var items = self.items.slice();
            var moved = items.splice(self.dragging, 1)[0];
            items.splice(index, 0, moved);
            self.dragging = null;
            self.set(items);
        });
    };

    /** Files dropped straight onto the field are uploaded and added to it. */
    Field.prototype.bindDrop = function () {
        var self = this;
        var hasFiles = function (e) { return e.dataTransfer && Array.prototype.indexOf.call(e.dataTransfer.types, 'Files') > -1; };
        this.root.addEventListener('dragover', function (e) {
            if (!hasFiles(e)) return;
            e.preventDefault();
            self.root.classList.add('is-dropping');
        });
        this.root.addEventListener('dragleave', function (e) {
            if (!self.root.contains(e.relatedTarget)) self.root.classList.remove('is-dropping');
        });
        this.root.addEventListener('drop', function (e) {
            if (!hasFiles(e)) return;
            e.preventDefault();
            self.root.classList.remove('is-dropping');
            var files = Array.prototype.slice.call(e.dataTransfer.files, 0, self.multiple ? 20 : 1);
            var issues = files.map(function (f) { return problem(f, self.type); }).filter(Boolean);
            if (issues.length) { notify(issues[0], 'error'); files = files.filter(function (f) { return !problem(f, self.type); }); }
            if (!files.length) return;
            self.root.classList.add('is-uploading');
            self.status.textContent = 'در حال آپلود ' + files.length + ' فایل…';
            var saved = [];
            files.reduce(function (chain, file) {
                return chain.then(function () {
                    return uploadOne(file, {size: self.type === 'video' ? '' : self.size}).then(function (items) { saved = saved.concat(items); })
                        .catch(function (message) { notify(message, 'error'); });
                });
            }, Promise.resolve()).then(function () {
                self.root.classList.remove('is-uploading');
                self.status.textContent = '';
                if (saved.length) {
                    self.set(self.multiple ? self.items.concat(saved) : saved);
                    notify(saved.length + ' فایل آپلود شد');
                }
            });
        });
    };

    /* ======================================================================
       Boot
       ====================================================================== */
    document.querySelectorAll('[data-mm-picker]').forEach(function (root) { root.mmField = new Field(root); });
    document.querySelectorAll('[data-mm-manager]').forEach(function (root) {
        var library = new Library(root, 'manage');
        library.setType('image');
        library.reload();
    });
    window.MediaPicker = {
        /** Empties a field, e.g. when a modal form is reused for another record. */
        reset: function (input) {
            var root = input.closest('[data-mm-picker]');
            if (root && root.mmField) root.mmField.set([]);
        }
    };
})();
