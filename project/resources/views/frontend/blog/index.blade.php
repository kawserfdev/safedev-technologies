@extends('layouts.front')

@php
    $metaDesc = 'News, tips and insights from our team on web, software, hosting and digital marketing.';
@endphp

@section('meta')
    <title>{{ __('Blog') }} - {{ $gs->title }}</title>
    <meta name="description" content="{{ $metaDesc }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:title" content="{{ __('Blog') }} - {{ $gs->title }}" />
    <meta property="og:description" content="{{ $metaDesc }}" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:type" content="website" />
@endsection

@push('styles')
<style>
    .bl-page { padding: 90px 0; background: #f5f8fd; }
    .bl-toolbar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px; margin-bottom: 36px; }
    .bl-cats { display: flex; flex-wrap: wrap; gap: 8px; }
    .bl-cats a { padding: 8px 16px; border-radius: 999px; background: #fff; border: 1px solid #e3e8f2; color: #0d1a3a; font-size: 14px; font-weight: 500; transition: all .2s; }
    .bl-cats a:hover, .bl-cats a.active { background: var(--base-skin, #2563eb); border-color: var(--base-skin, #2563eb); color: #fff; }
    .bl-search { position: relative; width: 100%; max-width: 320px; }
    .bl-search input { width: 100%; height: 48px; padding: 0 52px 0 20px; border-radius: 999px; border: 1px solid #e3e8f2; background: #fff; font-size: 15px; }
    .bl-search button { position: absolute; right: 4px; top: 4px; width: 40px; height: 40px; border: 0; border-radius: 50%; background: var(--base-skin, #2563eb); color: #fff; }
    .bl-grid > div { margin-bottom: 30px; }
    .bl-card { height: 100%; margin: 0 !important; }
    .bl-empty { padding: 70px 20px; text-align: center; background: #fff; border-radius: 20px; }
    .bl-empty i { font-size: 42px; color: var(--base-skin, #2563eb); margin-bottom: 14px; display: block; }
    .bl-page .pagination { justify-content: center; gap: 6px; margin-top: 10px; }
    .bl-page .page-link { border-radius: 10px !important; min-width: 42px; height: 42px; display: grid; place-items: center; border-color: #e3e8f2; color: #0d1a3a; font-weight: 600; }
    .bl-page .page-item.active .page-link { background: var(--base-skin, #2563eb); border-color: var(--base-skin, #2563eb); color: #fff; }
    @media (max-width: 767px) { .bl-page { padding: 60px 0; } .bl-search { max-width: none; } }
</style>
@endpush

@section('contents')

    @include('frontend.partials.page-banner', [
        'title' => 'Our latest [articles]',
        'subtitle' => 'News, tips and insights from our team.',
        'crumb' => 'Blog',
    ])

    <section class="bl-page">
        <div class="container">
            <div class="bl-toolbar">
                <div class="bl-cats">
                    <a href="{{ route('front.blog.index') }}" class="{{ $category === '' ? 'active' : '' }}">All</a>
                    @foreach (array_slice($categories, 0, 8, true) as $cat => $count)
                        <a href="{{ route('front.blog.index', ['category' => $cat]) }}" class="{{ strcasecmp($category, $cat) === 0 ? 'active' : '' }}">{{ $cat }}</a>
                    @endforeach
                </div>
                <form class="bl-search" action="{{ route('front.blog.index') }}" method="GET">
                    <input type="search" name="q" value="{{ $search }}" placeholder="Search articles...">
                    <button type="submit" aria-label="Search"><i class="fa fa-search"></i></button>
                </form>
            </div>

            @if ($posts->count())
                <div class="row bl-grid">
                    @foreach ($posts as $post)
                        <div class="col-lg-4 col-md-6">
                            @include('frontend.blog._card', ['post' => $post])
                        </div>
                    @endforeach
                </div>
                {{ $posts->links('pagination::bootstrap-5') }}
            @else
                <div class="bl-empty">
                    <i class="fa fa-newspaper-o"></i>
                    <h4>No articles found</h4>
                    <p class="mb-0">Try a different search or category.</p>
                </div>
            @endif
        </div>
    </section>

@endsection
