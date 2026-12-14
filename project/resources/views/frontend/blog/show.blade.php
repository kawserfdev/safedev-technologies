@extends('layouts.front')

@php
    $metaTitle = $post->meta_title ?: $post->title;
    $metaDesc = $post->meta_description ?: $post->summary;
@endphp

@section('meta')
    <title>{{ $metaTitle }} - {{ $gs->title }}</title>
    <meta name="description" content="{{ $metaDesc }}">
    <meta name="keywords" content="{{ $post->categories }}">
    <link rel="canonical" href="{{ $post->url }}">
    <meta property="og:title" content="{{ $metaTitle }}" />
    <meta property="og:description" content="{{ $metaDesc }}" />
    <meta property="og:image" content="{{ $post->image_url }}" />
    <meta property="og:url" content="{{ $post->url }}" />
    <meta property="og:type" content="article" />
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $metaTitle }}">
    <meta name="twitter:description" content="{{ $metaDesc }}">
    <meta name="twitter:image" content="{{ $post->image_url }}">
@endsection

@push('styles')
<style>
    .bp-page { padding: 90px 0; background: #f5f8fd; }
    .bp-article { background: #fff; border-radius: 20px; padding: 28px; box-shadow: 0 10px 30px rgba(13,26,58,.05); }
    .bp-cover { width: 100%; aspect-ratio: 16/9; object-fit: cover; border-radius: 16px; margin-bottom: 26px; }
    .bp-meta { display: flex; flex-wrap: wrap; align-items: center; gap: 10px 22px; margin-bottom: 16px; color: #5b6478; font-size: 14px; }
    .bp-meta img { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; margin-right: 10px; }
    .bp-meta .bp-author { display: flex; align-items: center; color: #0d1a3a; font-weight: 600; }
    .bp-meta i { color: var(--base-skin, #2563eb); margin-right: 6px; }
    .bp-tags { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 14px; }
    .bp-tags a { padding: 5px 14px; border-radius: 999px; border: 1px solid #d6dcea; color: #0d1a3a; font-size: 13px; }
    .bp-tags a:hover { background: var(--base-skin, #2563eb); border-color: var(--base-skin, #2563eb); color: #fff; }
    .bp-article h1 { font-size: clamp(26px, 3.4vw, 40px); line-height: 1.25; margin-bottom: 18px; }
    .bp-content { font-size: 17px; line-height: 1.85; color: #3d4659; }
    .bp-content img { max-width: 100%; height: auto; border-radius: 12px; }
    .bp-content h2, .bp-content h3, .bp-content h4 { margin: 28px 0 12px; }
    .bp-content blockquote { margin: 24px 0; padding: 18px 24px; border-left: 4px solid var(--base-skin, #2563eb); background: #f5f8fd; border-radius: 0 12px 12px 0; }
    .bp-share { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; margin-top: 30px; padding-top: 22px; border-top: 1px solid #edf0f6; }
    .bp-share strong { margin-right: 6px; color: #0d1a3a; }
    .bp-share a { width: 40px; height: 40px; border-radius: 50%; display: grid; place-items: center; background: #f0f4fb; color: #0d1a3a; transition: all .2s; }
    .bp-share a:hover { background: var(--base-skin, #2563eb); color: #fff; }
    .bp-side { position: sticky; top: 110px; }
    .bp-widget { background: #fff; border-radius: 20px; padding: 24px; margin-bottom: 24px; box-shadow: 0 10px 30px rgba(13,26,58,.05); }
    .bp-widget h4 { font-size: 20px; margin-bottom: 18px; }
    .bp-search { position: relative; }
    .bp-search input { width: 100%; height: 48px; padding: 0 52px 0 18px; border-radius: 12px; border: 1px solid #e3e8f2; }
    .bp-search button { position: absolute; right: 4px; top: 4px; width: 40px; height: 40px; border: 0; border-radius: 10px; background: var(--base-skin, #2563eb); color: #fff; }
    .bp-recent { display: flex; gap: 14px; align-items: center; padding: 10px 0; border-bottom: 1px solid #f0f2f7; }
    .bp-recent:last-child { border-bottom: 0; }
    .bp-recent img { width: 76px; height: 64px; border-radius: 10px; object-fit: cover; flex-shrink: 0; }
    .bp-recent a { color: #0d1a3a; font-weight: 600; font-size: 15px; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .bp-recent small { color: #7a8397; font-size: 13px; }
    .bp-cat-list { list-style: none; padding: 0; margin: 0; }
    .bp-cat-list a { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #f0f2f7; color: #3d4659; }
    .bp-cat-list li:last-child a { border-bottom: 0; }
    .bp-cat-list a:hover { color: var(--base-skin, #2563eb); }
    .bp-related { margin-top: 70px; }
    .bp-related .bl-card { height: 100%; margin: 0 !important; }
    @media (max-width: 991px) { .bp-side { position: static; margin-top: 30px; } }
    @media (max-width: 767px) { .bp-page { padding: 60px 0; } .bp-article { padding: 18px; } }
</style>
@endpush

@section('contents')

    @include('frontend.partials.page-banner', [
        'title' => $post->title,
        'crumbs' => ['Blog' => route('front.blog.index')],
        'crumb' => \Illuminate\Support\Str::limit($post->title, 40),
    ])

    <section class="bp-page">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <article class="bp-article">
                        <img class="bp-cover" src="{{ $post->image_url }}" alt="{{ $post->title }}">
                        @if ($post->category_list)
                            <div class="bp-tags">
                                @foreach ($post->category_list as $cat)
                                    <a href="{{ route('front.blog.index', ['category' => $cat]) }}">{{ $cat }}</a>
                                @endforeach
                            </div>
                        @endif
                        <h1>{{ $post->title }}</h1>
                        <div class="bp-meta">
                            <span class="bp-author"><img src="{{ $post->author_photo_url }}" alt="">{{ $post->author_name }}</span>
                            <span><i class="fa fa-calendar"></i>{{ optional($post->published_at)->format('d M, Y') }}</span>
                            <span><i class="fa fa-clock-o"></i>{{ $post->reading_time }} min read</span>
                            <span><i class="fa fa-eye"></i>{{ number_format($post->views) }} views</span>
                        </div>
                        <div class="bp-content">{!! $post->content !!}</div>

                        @php $shareUrl = urlencode($post->url); $shareTitle = urlencode($post->title); @endphp
                        <div class="bp-share">
                            <strong>Share:</strong>
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="fa fa-facebook"></i></a>
                            <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareTitle }}" target="_blank" rel="noopener" aria-label="X"><i class="fa fa-twitter"></i></a>
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="fa fa-linkedin"></i></a>
                            <a href="https://wa.me/?text={{ $shareTitle }}%20{{ $shareUrl }}" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fa fa-whatsapp"></i></a>
                        </div>
                    </article>
                </div>

                <div class="col-lg-4">
                    <aside class="bp-side">
                        <div class="bp-widget">
                            <form class="bp-search" action="{{ route('front.blog.index') }}" method="GET">
                                <input type="search" name="q" placeholder="Search articles...">
                                <button type="submit" aria-label="Search"><i class="fa fa-search"></i></button>
                            </form>
                        </div>

                        @if ($recent->count())
                            <div class="bp-widget">
                                <h4>Recent posts</h4>
                                @foreach ($recent as $r)
                                    <div class="bp-recent">
                                        <img src="{{ $r->image_url }}" alt="" loading="lazy">
                                        <div>
                                            <a href="{{ $r->url }}">{{ $r->title }}</a>
                                            <small>{{ optional($r->published_at)->format('d M, Y') }}</small>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        @if ($categories)
                            <div class="bp-widget">
                                <h4>Categories</h4>
                                <ul class="bp-cat-list">
                                    @foreach ($categories as $cat => $count)
                                        <li><a href="{{ route('front.blog.index', ['category' => $cat]) }}"><span>{{ $cat }}</span><span>({{ $count }})</span></a></li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </aside>
                </div>
            </div>

            @if ($related->count())
                <div class="bp-related">
                    <div class="section-title-block text-center pb-20">
                        <div class="subtitle-wrapper"><div class="subtitle"><h2>Keep reading</h2></div></div>
                        <div class="section-title"><h3 class="title">Related <span>articles</span></h3></div>
                    </div>
                    <div class="row">
                        @foreach ($related as $rp)
                            <div class="col-lg-4 col-md-6 mb-30">
                                @include('frontend.blog._card', ['post' => $rp])
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

@endsection
