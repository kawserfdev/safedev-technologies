@extends('layouts.dashboard')
@section('title', 'Video tutorials — ' . ($product->name ?? 'Product'))

@push('styles')
<style>
    .vt-page .vt-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 16px; }
    .vt-page .vt-card {
        background: var(--db-card, #fff); border: 1px solid var(--db-line, #e8ecf3);
        border-radius: 16px; overflow: hidden; display: flex; flex-direction: column;
    }
    .vt-page .vt-thumb {
        position: relative; width: 100%; aspect-ratio: 16 / 9; padding: 0; border: 0;
        background: #0f172a; cursor: pointer; display: block; overflow: hidden;
    }
    .vt-page .vt-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .vt-page .vt-play {
        position: absolute; inset: 0; display: flex; align-items: center; justify-content: center;
        background: rgba(15, 23, 42, .35); color: #fff;
    }
    .vt-page .vt-play i {
        width: 52px; height: 52px; border-radius: 50%; background: var(--db-accent, #2563eb);
        display: inline-flex; align-items: center; justify-content: center; font-size: 18px; padding-left: 3px;
    }
    .vt-page .vt-embed { position: relative; width: 100%; aspect-ratio: 16 / 9; background: #0f172a; }
    .vt-page .vt-embed iframe { position: absolute; inset: 0; width: 100%; height: 100%; border: 0; }
    .vt-page .vt-body { padding: 14px 16px 16px; }
    .vt-page .vt-title { margin: 0; font-size: 15px; font-weight: 700; color: var(--db-text, #0f172a); line-height: 1.4; }
</style>
@endpush

@section('contents')
<div class="vt-page">
    <div class="db-page-head">
        <div>
            <h2>Video tutorials</h2>
            <p>{{ $product->name ?? 'Digital product' }} — watch setup and usage guides for your purchase.</p>
        </div>
        <div class="db-page-actions">
            <a href="{{ route('user.digital-downloads.index') }}" class="db-btn light">
                <i class="fa-solid fa-arrow-left"></i> All downloads
            </a>
            @if($product?->hasDriveFolderAccess() || $product?->hasDirectDownload())
                <a href="{{ route('user.digital-downloads.browse', $order->id) }}" class="db-btn outline">
                    <i class="fa-solid fa-folder-open"></i> Browse files
                </a>
            @endif
        </div>
    </div>

    <div class="db-card">
        <div class="db-card-head">
            <div>
                <h3><i class="fa-solid fa-circle-play"></i> Tutorials</h3>
                <p>{{ count($tutorials) }} {{ count($tutorials) === 1 ? 'video' : 'videos' }} unlocked with order #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</p>
            </div>
        </div>

        <div class="p-3 p-md-4">
            <div class="vt-grid">
                @foreach($tutorials as $tutorial)
                    @php
                        $title = $tutorial['title'] ?? 'Tutorial';
                        $url = trim((string) ($tutorial['url'] ?? ''));
                        $videoId = $product->tutorialVideoId($url);
                        $embedUrl = $product->tutorialEmbedUrl($url);
                        $thumb = $product->tutorialThumbnailUrl($videoId);
                    @endphp
                    <article class="vt-card">
                        @if($embedUrl && $thumb)
                            <button type="button" class="vt-thumb js-vt-play" data-embed="{{ $embedUrl }}" aria-label="Play {{ $title }}">
                                <img src="{{ $thumb }}" alt="{{ $title }}" loading="lazy">
                                <span class="vt-play"><i class="fa-solid fa-play"></i></span>
                            </button>
                        @elseif($embedUrl)
                            <div class="vt-embed">
                                <iframe src="{{ $embedUrl }}"
                                        title="{{ $title }}"
                                        loading="lazy"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                        allowfullscreen></iframe>
                            </div>
                        @else
                            <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="vt-thumb">
                                <span class="vt-play"><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
                            </a>
                        @endif
                        <div class="vt-body">
                            <h4 class="vt-title">{{ $title }}</h4>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.js-vt-play').forEach(function (button) {
        button.addEventListener('click', function () {
            var embedUrl = button.getAttribute('data-embed');
            if (!embedUrl) return;
            var wrap = document.createElement('div');
            wrap.className = 'vt-embed';
            var iframe = document.createElement('iframe');
            iframe.src = embedUrl + (embedUrl.indexOf('?') >= 0 ? '&' : '?') + 'autoplay=1';
            iframe.title = button.getAttribute('aria-label') || 'Tutorial';
            iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
            iframe.allowFullscreen = true;
            wrap.appendChild(iframe);
            button.replaceWith(wrap);
        });
    });
});
</script>
@endpush
