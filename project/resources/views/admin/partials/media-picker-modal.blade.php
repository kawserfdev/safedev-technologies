<div class="modal fade" id="adminMediaPickerModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-images"></i> {{ __('Media Library') }}</h5>
                <button type="button" class="close js-media-picker-close" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="d-flex flex-wrap align-items-end mb-3" style="gap:10px;">
                    <div>
                        <label class="small font-weight-bold d-block mb-1">{{ __('Folder') }}</label>
                        <select id="mediaPickerFolder" class="form-control form-control-sm" style="min-width:140px">
                            <option value="">{{ __('All') }}</option>
                        </select>
                    </div>
                    <div style="flex:1;min-width:160px">
                        <label class="small font-weight-bold d-block mb-1">{{ __('Search') }}</label>
                        <input type="text" id="mediaPickerSearch" class="form-control form-control-sm" placeholder="{{ __('Search files…') }}">
                    </div>
                    <button type="button" class="btn btn-sm btn-primary" id="mediaPickerRefresh"><i class="fas fa-sync-alt"></i></button>
                    <label class="btn btn-sm btn-success mb-0" style="cursor:pointer">
                        <i class="fas fa-upload"></i> {{ __('Upload') }}
                        <input type="file" id="mediaPickerUpload" accept="image/*" hidden>
                    </label>
                </div>
                <div id="mediaPickerStatus" class="small text-muted mb-2">{{ __('Loading…') }}</div>
                <div id="mediaPickerGrid" class="media-picker-grid"></div>
            </div>
        </div>
    </div>
</div>

<style>
    .media-picker-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 10px; min-height: 120px; }
    .media-picker-item { border: 2px solid #e5eaf2; border-radius: 10px; overflow: hidden; cursor: pointer; background: #fff; transition: border-color .15s; text-align: left; padding: 0; width: 100%; }
    .media-picker-item:hover, .media-picker-item.is-selected { border-color: #2563eb; }
    .media-picker-item img { width: 100%; aspect-ratio: 4/3; object-fit: cover; display: block; background: #0f172a; }
    .media-picker-item span { display: block; padding: 6px 8px; font-size: 11px; color: #475569; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    #adminMediaPickerModal.show { display: block; }
    .media-picker-backdrop {
        position: fixed; inset: 0; background: rgba(15, 23, 42, .45); z-index: 1040;
    }
    #adminMediaPickerModal { z-index: 1050; }
</style>

<script>
(function () {
    if (window.AdminMediaPicker) return;

    var listUrl = @json(route('admin.media.list'));
    var uploadUrl = @json(route('admin.media.store'));
    var csrf = @json(csrf_token());
    var activeField = null;
    var preferredFolder = '';
    var backdropEl = null;

    function qs(sel, root) { return (root || document).querySelector(sel); }

    function showModal() {
        var modal = qs('#adminMediaPickerModal');
        if (!modal) return;
        if (!backdropEl) {
            backdropEl = document.createElement('div');
            backdropEl.className = 'media-picker-backdrop';
            backdropEl.addEventListener('click', hideModal);
        }
        document.body.appendChild(backdropEl);
        document.body.classList.add('modal-open');
        modal.classList.add('show');
        modal.style.display = 'block';
        modal.setAttribute('aria-hidden', 'false');
    }

    function hideModal() {
        var modal = qs('#adminMediaPickerModal');
        if (modal) {
            modal.classList.remove('show');
            modal.style.display = 'none';
            modal.setAttribute('aria-hidden', 'true');
        }
        if (backdropEl && backdropEl.parentNode) {
            backdropEl.parentNode.removeChild(backdropEl);
        }
        document.body.classList.remove('modal-open');
    }

    function setPreview(field, url, path) {
        var pathInput = qs('.js-media-library-path', field);
        var fileInput = qs('.js-media-file', field);
        var preview = qs('.js-media-preview', field);
        var img = qs('.js-media-preview-img', field);
        if (pathInput) pathInput.value = path || '';
        if (fileInput) {
            fileInput.value = '';
            fileInput.removeAttribute('required');
        }
        if (preview) preview.style.display = path ? '' : 'none';
        if (img) {
            if (url) {
                img.src = url;
                img.style.display = '';
            } else {
                img.removeAttribute('src');
                img.style.display = 'none';
            }
        }
    }

    function openFor(field) {
        activeField = field;
        preferredFolder = field.getAttribute('data-folder') || '';
        var search = qs('#mediaPickerSearch');
        if (search) search.value = '';
        loadItems(preferredFolder, '');
        showModal();
    }

    function fillFolders(folders) {
        var select = qs('#mediaPickerFolder');
        if (!select) return;
        var current = select.value || preferredFolder || '';
        select.innerHTML = '<option value="">All</option>';
        (folders || []).forEach(function (f) {
            var opt = document.createElement('option');
            opt.value = f;
            opt.textContent = f;
            select.appendChild(opt);
        });
        if (current) select.value = current;
    }

    function loadItems(folder, q) {
        var status = qs('#mediaPickerStatus');
        var grid = qs('#mediaPickerGrid');
        if (!status || !grid) return;
        status.textContent = 'Loading…';
        grid.innerHTML = '';
        var url = listUrl + '?folder=' + encodeURIComponent(folder || '') + '&q=' + encodeURIComponent(q || '');
        fetch(url, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                fillFolders(data.folders || []);
                var folderSelect = qs('#mediaPickerFolder');
                if (preferredFolder && folderSelect) {
                    folderSelect.value = preferredFolder;
                    preferredFolder = '';
                }
                status.textContent = (data.count || 0) + ' image(s)';
                (data.items || []).forEach(function (item) {
                    var card = document.createElement('button');
                    card.type = 'button';
                    card.className = 'media-picker-item';
                    card.innerHTML = '<img src="' + item.url + '" alt="" loading="lazy"><span>' + item.name + '</span>';
                    card.addEventListener('click', function () {
                        if (!activeField) return;
                        setPreview(activeField, item.url, item.path);
                        hideModal();
                    });
                    grid.appendChild(card);
                });
                if (!(data.items || []).length) {
                    grid.innerHTML = '<div class="text-muted small py-4 text-center" style="grid-column:1/-1">No images found</div>';
                }
            })
            .catch(function () {
                status.textContent = 'Failed to load media';
            });
    }

    document.addEventListener('click', function (e) {
        var openBtn = e.target.closest('.js-open-media-picker');
        if (openBtn) {
            e.preventDefault();
            e.stopPropagation();
            var field = openBtn.closest('.media-picker-field');
            if (field) openFor(field);
            return;
        }
        var clearBtn = e.target.closest('.js-clear-media-pick');
        if (clearBtn) {
            e.preventDefault();
            var field = clearBtn.closest('.media-picker-field');
            if (field) setPreview(field, '', '');
            return;
        }
        if (e.target.closest('.js-media-picker-close')) {
            e.preventDefault();
            hideModal();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') hideModal();
    });

    document.addEventListener('change', function (e) {
        if (!e.target.classList.contains('js-media-file')) return;
        var field = e.target.closest('.media-picker-field');
        if (!field) return;
        var pathInput = qs('.js-media-library-path', field);
        if (pathInput) pathInput.value = '';
        var preview = qs('.js-media-preview', field);
        if (preview && e.target.files && e.target.files[0]) {
            var img = qs('.js-media-preview-img', field);
            var url = URL.createObjectURL(e.target.files[0]);
            if (img) {
                img.src = url;
                img.style.display = '';
            }
            preview.style.display = '';
        }
    });

    function bindControls() {
        var refresh = qs('#mediaPickerRefresh');
        var folder = qs('#mediaPickerFolder');
        var search = qs('#mediaPickerSearch');
        var upload = qs('#mediaPickerUpload');

        if (refresh) {
            refresh.addEventListener('click', function () {
                loadItems((folder && folder.value) || '', (search && search.value) || '');
            });
        }
        if (folder) {
            folder.addEventListener('change', function () {
                loadItems(this.value, (search && search.value) || '');
            });
        }
        if (search) {
            var searchTimer;
            search.addEventListener('input', function () {
                clearTimeout(searchTimer);
                var val = this.value;
                searchTimer = setTimeout(function () {
                    loadItems((folder && folder.value) || '', val);
                }, 250);
            });
        }
        if (upload) {
            upload.addEventListener('change', function () {
                if (!this.files || !this.files[0]) return;
                var fd = new FormData();
                fd.append('file', this.files[0]);
                fd.append('folder', (folder && folder.value) || 'library');
                fd.append('_token', csrf);
                fetch(uploadUrl, { method: 'POST', body: fd, headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(function (r) { return r.json(); })
                    .then(function (data) {
                        if (!data.ok) {
                            alert(data.message || 'Upload failed');
                            return;
                        }
                        loadItems((folder && folder.value) || '', (search && search.value) || '');
                    })
                    .catch(function () { alert('Upload failed'); });
                this.value = '';
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', bindControls);
    } else {
        bindControls();
    }

    window.AdminMediaPicker = { openFor: openFor, show: showModal, hide: hideModal };
})();
</script>
