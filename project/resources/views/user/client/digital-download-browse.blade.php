@extends('layouts.dashboard')
@section('title', 'Browse files — ' . ($product->name ?? 'Downloads'))

@push('styles')
<style>
    .df-page .df-crumb { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; margin: 0; padding: 0; list-style: none; }
    .df-page .df-crumb li { display: inline-flex; align-items: center; gap: 6px; color: var(--db-muted); font-size: 13px; font-weight: 600; }
    .df-page .df-crumb a { color: var(--db-accent, #2563eb); text-decoration: none; }
    .df-page .df-crumb a:hover { text-decoration: underline; }
    .df-page .df-crumb .sep { opacity: .45; }
    .df-page .df-table .df-name { display: flex; align-items: center; gap: 12px; min-width: 0; }
    .df-page .df-icon {
        width: 42px; height: 42px; border-radius: 12px; flex-shrink: 0;
        display: inline-flex; align-items: center; justify-content: center;
        background: #eef2ff; color: #4f46e5; font-size: 16px;
    }
    .df-page .df-icon.folder { background: #fff7ed; color: #ea580c; }
    .df-page .df-icon.zip { background: #fef3c7; color: #b45309; }
    .df-page .df-icon.img { background: #ecfdf5; color: #059669; }
    .df-page .df-icon.pdf { background: #fef2f2; color: #dc2626; }
    .df-page .df-title { font-weight: 700; color: var(--db-text, #0f172a); word-break: break-word; }
    .df-page .df-sub { display: block; font-size: 12.5px; color: var(--db-muted); margin-top: 2px; }
    .df-page .df-actions { display: inline-flex; flex-wrap: wrap; gap: 8px; justify-content: flex-end; }
    @media (max-width: 767.98px) {
        .df-page .df-table thead { display: none; }
        .df-page .df-table, .df-page .df-table tbody, .df-page .df-table tr, .df-page .df-table td { display: block; width: 100%; }
        .df-page .df-table tbody tr { padding: 14px 16px; border-bottom: 1px solid var(--db-line); }
        .df-page .df-table tbody td { display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 6px 0; border: 0; text-align: right; }
        .df-page .df-table tbody td::before { content: attr(data-label); color: var(--db-muted); font-size: 12px; font-weight: 600; text-align: left; }
        .df-page .df-table tbody td.df-main { display: block; text-align: left; padding-bottom: 10px; }
        .df-page .df-table tbody td.df-main::before, .df-page .df-table tbody td.df-act::before { display: none; }
        .df-page .df-actions { width: 100%; }
        .df-page .df-actions .db-btn { flex: 1; }
    }
</style>
@endpush

@section('contents')
@php
    $fmtSize = function (?int $bytes): string {
        if ($bytes === null || $bytes < 0) return '—';
        if ($bytes < 1024) return $bytes . ' B';
        if ($bytes < 1048576) return number_format($bytes / 1024, 1) . ' KB';
        if ($bytes < 1073741824) return number_format($bytes / 1048576, 1) . ' MB';
        return number_format($bytes / 1073741824, 2) . ' GB';
    };
    $iconClass = function (array $item): string {
        if (! empty($item['is_folder'])) {
            return 'folder';
        }
        $mime = strtolower((string) ($item['mimeType'] ?? ''));
        $name = strtolower((string) ($item['name'] ?? ''));
        if (str_contains($mime, 'pdf') || str_ends_with($name, '.pdf')) {
            return 'pdf';
        }
        if (str_starts_with($mime, 'image/') || preg_match('/\.(png|jpe?g|gif|webp|svg)$/', $name)) {
            return 'img';
        }
        if (str_contains($mime, 'zip') || preg_match('/\.(zip|rar|7z)$/', $name)) {
            return 'zip';
        }

        return '';
    };
    $fa = function (array $item) use ($iconClass): string {
        if (! empty($item['is_folder'])) {
            return 'fa-solid fa-folder';
        }

        return match ($iconClass($item)) {
            'pdf' => 'fa-solid fa-file-pdf',
            'img' => 'fa-solid fa-file-image',
            'zip' => 'fa-solid fa-file-zipper',
            default => 'fa-solid fa-file',
        };
    };
@endphp
<div class="df-page">
    <div class="db-page-head">
        <div>
            <h2>Browse files</h2>
            <p>{{ $product->name ?? 'Digital product' }} — open folders and download files from your purchase.</p>
        </div>
        <div class="db-page-actions">
            <a href="{{ route('user.digital-downloads.index') }}" class="db-btn light">
                <i class="fa-solid fa-arrow-left"></i> All downloads
            </a>
        </div>
    </div>

    <div class="db-card">
        <div class="db-card-head">
            <div style="min-width:0;flex:1;">
                <h3><i class="fa-solid fa-folder-tree"></i> File library</h3>
                <ul class="df-crumb mt-2" aria-label="Folder path">
                    @foreach($breadcrumb as $i => $crumb)
                        <li>
                            @if($i > 0)<span class="sep"><i class="fa-solid fa-chevron-right"></i></span>@endif
                            @if(!$loop->last && $crumb['id'])
                                <a href="{{ route('user.digital-downloads.browse', ['order' => $order->id, 'folder' => $crumb['id']]) }}">{{ $crumb['name'] }}</a>
                            @else
                                <span>{{ $crumb['name'] }}</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="db-table-wrap">
            <table class="db-table df-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Size</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                        <tr>
                            <td class="df-main" data-label="Name">
                                <div class="df-name">
                                    <span class="df-icon {{ $iconClass($item) }}"><i class="{{ $fa($item) }}"></i></span>
                                    <div style="min-width:0;">
                                        @if($item['is_folder'])
                                            <a class="df-title" href="{{ route('user.digital-downloads.browse', ['order' => $order->id, 'folder' => $item['id']]) }}">{{ $item['name'] }}</a>
                                            <span class="df-sub">Folder</span>
                                        @else
                                            <span class="df-title">{{ $item['name'] }}</span>
                                            <span class="df-sub">{{ $item['mimeType'] ?: 'File' }}</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td data-label="Type">{{ $item['is_folder'] ? 'Folder' : 'File' }}</td>
                            <td data-label="Size">{{ $item['is_folder'] ? '—' : $fmtSize($item['size'] ?? null) }}</td>
                            <td class="text-end df-act" data-label="Action">
                                <div class="df-actions">
                                    @if($item['is_folder'])
                                        <a href="{{ route('user.digital-downloads.browse', ['order' => $order->id, 'folder' => $item['id']]) }}" class="db-btn outline sm">
                                            <i class="fa-solid fa-folder-open"></i> Open
                                        </a>
                                    @else
                                        <a href="{{ route('user.digital-downloads.file', ['order' => $order->id, 'fileId' => $item['id']]) }}" class="db-btn sm" target="_blank" rel="noopener">
                                            <i class="fa-brands fa-google-drive"></i> Open in Drive
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                <div class="db-empty">
                                    <div class="db-empty-icon"><i class="fa-solid fa-folder-open"></i></div>
                                    <h4>This folder is empty</h4>
                                    <p>No files or subfolders were found here.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
