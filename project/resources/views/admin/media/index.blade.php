@extends('layouts.admin')

@section('content')
<div class="content-area adm-pro">
    @include('admin.partials.pro-hero', [
        'icon' => 'fas fa-photo-video',
        'title' => __('Media Library'),
        'subtitle' => __('Browse, upload and delete all uploaded images'),
        'breadcrumbs' => [
            ['label' => __('Dashboard'), 'url' => route('admin.dashboard')],
            ['label' => __('Media Library'), 'url' => null],
        ],
        'action' => null,
    ])

    @include('includes.admin.form-both')

    <div class="adm-panel mb-3">
        <div class="adm-panel__body">
            <form method="GET" action="{{ route('admin.media.index') }}" class="row align-items-end" style="gap:12px 0">
                <div class="col-md-3">
                    <label class="small font-weight-bold">{{ __('Folder') }}</label>
                    <select name="folder" class="form-control">
                        <option value="">{{ __('All folders') }}</option>
                        @foreach($folders as $f)
                            <option value="{{ $f }}" {{ ($folder ?? '') === $f ? 'selected' : '' }}>{{ $f }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="small font-weight-bold">{{ __('Search') }}</label>
                    <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="{{ __('File name…') }}">
                </div>
                <div class="col-md-5 d-flex flex-wrap" style="gap:8px">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> {{ __('Filter') }}</button>
                    <a href="{{ route('admin.media.index') }}" class="btn btn-light">{{ __('Reset') }}</a>
                    <label class="btn btn-success mb-0" style="cursor:pointer">
                        <i class="fas fa-cloud-upload-alt"></i> {{ __('Upload') }}
                        <input type="file" id="mediaPageUpload" accept="image/*" hidden>
                    </label>
                </div>
            </form>
        </div>
    </div>

    <div class="adm-panel">
        <div class="adm-panel__head d-flex justify-content-between align-items-center">
            <h3 class="adm-panel__title mb-0"><i class="fas fa-images"></i> {{ __('All images') }} <span class="badge badge-secondary">{{ count($items) }}</span></h3>
        </div>
        <div class="adm-panel__body">
            @if(count($items))
                <div class="media-lib-grid">
                    @foreach($items as $item)
                        <article class="media-lib-card" data-path="{{ $item['path'] }}">
                            <div class="media-lib-thumb">
                                <img src="{{ $item['url'] }}" alt="{{ $item['name'] }}" loading="lazy">
                            </div>
                            <div class="media-lib-meta">
                                <strong title="{{ $item['name'] }}">{{ \Illuminate\Support\Str::limit($item['name'], 28) }}</strong>
                                <span>{{ $item['folder'] }} · {{ number_format($item['size'] / 1024, 1) }} KB</span>
                            </div>
                            <div class="media-lib-actions">
                                <a href="{{ $item['url'] }}" target="_blank" class="btn btn-sm btn-outline-primary" title="Open"><i class="fas fa-external-link-alt"></i></a>
                                <button type="button" class="btn btn-sm btn-outline-danger js-media-page-delete" data-path="{{ $item['path'] }}" title="Delete"><i class="fas fa-trash"></i></button>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="text-center text-muted py-5">
                    <i class="fas fa-folder-open fa-2x mb-2 d-block"></i>
                    {{ __('No images found.') }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .media-lib-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 14px; }
    .media-lib-card { border: 1px solid #e5eaf2; border-radius: 12px; overflow: hidden; background: #fff; display: flex; flex-direction: column; }
    .media-lib-thumb { aspect-ratio: 4/3; background: #0f172a; }
    .media-lib-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .media-lib-meta { padding: 10px 12px 4px; }
    .media-lib-meta strong { display: block; font-size: 13px; line-height: 1.3; color: #0f172a; }
    .media-lib-meta span { font-size: 11px; color: #64748b; }
    .media-lib-actions { padding: 8px 12px 12px; display: flex; gap: 6px; }
</style>
@endpush

@push('scripts')
<script>
(function () {
    var csrf = '{{ csrf_token() }}';
    var uploadUrl = @json(route('admin.media.store'));
    var deleteUrl = @json(route('admin.media.destroy'));

    document.getElementById('mediaPageUpload')?.addEventListener('change', function () {
        if (!this.files || !this.files[0]) return;
        var fd = new FormData();
        fd.append('file', this.files[0]);
        fd.append('folder', 'library');
        fd.append('_token', csrf);
        fetch(uploadUrl, { method: 'POST', body: fd, headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (data.ok) location.reload();
                else alert(data.message || 'Upload failed');
            })
            .catch(function () { alert('Upload failed'); });
        this.value = '';
    });

    document.querySelectorAll('.js-media-page-delete').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (!confirm('Delete this image permanently?')) return;
            var fd = new FormData();
            fd.append('path', btn.getAttribute('data-path'));
            fd.append('_token', csrf);
            fetch(deleteUrl, { method: 'POST', body: fd, headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
                .then(function (r) { return r.json().then(function (data) { return { okHttp: r.ok, data: data }; }); })
                .then(function (res) {
                    if (res.data && res.data.ok) {
                        btn.closest('.media-lib-card')?.remove();
                        return;
                    }
                    alert((res.data && res.data.message) || 'Delete failed — file may still be in the folder.');
                })
                .catch(function () { alert('Delete failed'); });
        });
    });
})();
</script>
@endpush
