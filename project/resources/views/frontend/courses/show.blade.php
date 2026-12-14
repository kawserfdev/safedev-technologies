@extends('layouts.front')
@section('title', $course->title)

@push('styles')
<style>
    .crs-show .crs-alert { display: flex; gap: 12px; align-items: flex-start; padding: 14px 18px; margin-bottom: 30px; border-radius: 14px; border: 1px solid; font-size: 15px; }
    .crs-show .crs-alert i { margin-top: 4px; }
    .crs-show .crs-alert.is-error { background: #fff4f4; border-color: #f6caca; color: #a12a2a; }
    .crs-show .crs-alert.is-success { background: #effaf3; border-color: #bfe8cf; color: #1a7a45; }

    .crs-show .crs-main.prt-row { padding: 90px 0 100px; }
    .crs-show .crs-block + .crs-block { margin-top: 60px; }
    .crs-show .section-title-block .section-title h3.title { font-size: clamp(30px, 3.4vw, 44px); line-height: 1.25; }
    .crs-show .crs-desc { color: #4a5770; font-size: 16px; line-height: 1.8; }
    .crs-show .crs-desc p:last-child { margin-bottom: 0; }

    .crs-show .crs-learn { padding: 34px 34px 30px; border-radius: 24px; background: var(--base-grey); }
    .crs-show .crs-learn .about-featured-icon-box-inner { align-items: flex-start; height: 100%; }
    .crs-show .crs-learn .prt-icon-box { padding-right: 14px; }
    .crs-show .crs-learn .prt-icon-box i { display: inline-block; font-size: 26px; line-height: 26px; color: var(--base-skin); transition: transform .8s; }
    .crs-show .crs-learn .about-featured-icon-box-inner:hover .prt-icon-box i { transform: rotateY(360deg); }
    .crs-show .crs-learn h4 { color: var(--base-dark); font-size: 18px; line-height: 1.35; font-weight: 600; margin: 0 0 4px; }
    .crs-show .crs-learn p { color: #5b6880; font-size: 14px; line-height: 1.6; margin: 0; }

    .crs-show .crs-curr-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 14px; margin-bottom: 26px; }
    .crs-show .crs-curr-head .section-title { margin-bottom: 0; }
    .crs-show .crs-curr-head .section-title h3.title { margin-bottom: 0; }
    .crs-show .crs-pill { display: inline-flex; align-items: center; gap: 8px; padding: 8px 16px; border-radius: 30px; border: 1px solid #d6deeb; background: #fff; color: var(--base-dark); font-size: 14px; font-weight: 500; }
    .crs-show .crs-pill i { color: var(--base-skin); }

    .crs-show .lesson-list-item { display: flex; align-items: center; justify-content: space-between; gap: 14px; padding: 18px 22px; margin-bottom: 14px; border: 1px solid #e3e8f0; border-radius: 16px; background: #fff; transition: border-color .25s, box-shadow .25s, transform .25s; }
    .crs-show .lesson-list-item:hover { border-color: color-mix(in srgb, var(--base-skin) 30%, #fff); box-shadow: 0 14px 30px rgba(0, 23, 70, .07); transform: translateX(4px); }
    .crs-show .lesson-list-item.lesson-preview { background: color-mix(in srgb, var(--base-skin) 5%, #fff); border-color: color-mix(in srgb, var(--base-skin) 22%, #fff); }
    .crs-show .lesson-num { flex: none; width: 44px; height: 44px; display: grid; place-items: center; border-radius: 12px; background: var(--base-grey); color: var(--base-dark); font-weight: 600; font-size: 15px; transition: background .25s, color .25s; }
    .crs-show .lesson-list-item:hover .lesson-num { background: var(--base-skin); color: #fff; }
    .crs-show .lesson-title { font-family: var(--base-headingfont); font-weight: 500; font-size: 17px; line-height: 1.4; color: var(--base-dark); }
    .crs-show .lesson-meta { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; margin-top: 4px; font-size: 13px; color: #5b6880; }
    .crs-show .lesson-tag { display: inline-block; padding: 2px 10px; border-radius: 20px; background: #e6f7ee; color: #1a8a4c; font-size: 12px; font-weight: 600; }
    .crs-show .lesson-lock { flex: none; width: 38px; height: 38px; display: grid; place-items: center; border-radius: 50%; background: var(--base-grey); color: #8a96ab; font-size: 14px; }
    .crs-show .lesson-lock.open { background: #e6f7ee; color: #1a8a4c; }
    .crs-show .crs-curr-empty { padding: 30px; border-radius: 16px; background: var(--base-grey); color: #5b6880; text-align: center; }

    .crs-show .crs-side { position: sticky; top: 110px; }
    .crs-show .crs-side-card { padding: 18px 18px 28px; border: 1px solid #e3e8f0; border-radius: 26px; background: #fff; box-shadow: 0 24px 60px rgba(0, 23, 70, .10); }
    .crs-show .crs-side-thumb { aspect-ratio: 16 / 10; border-radius: 18px; overflow: hidden; background: var(--base-grey); }
    .crs-show .crs-side-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .crs-show .crs-thumb-empty { width: 100%; height: 100%; display: grid; place-items: center; background: var(--base-dark); color: #fff; font-size: 52px; }
    .crs-show .crs-side-body { padding: 24px 10px 0; }
    .crs-show .crs-price { font-family: var(--base-headingfont); font-size: 40px; font-weight: 700; line-height: 1; color: var(--base-dark); }
    .crs-show .crs-price.is-free { color: #1a8a4c; }
    .crs-show .crs-price-note { display: block; margin-top: 8px; color: #8a96ab; font-size: 14px; }
    .crs-show .crs-side-list { margin: 22px 0 24px; padding: 20px 0 0 !important; border-top: 1px solid #e9edf4; list-style: none; }
    .crs-show .crs-side-list li { display: flex; align-items: center; gap: 12px; padding: 7px 0; color: #24324a; font-size: 15px; }
    .crs-show .crs-side-list li i { color: var(--base-skin); font-size: 18px; line-height: 1; }
    .crs-show .crs-progress-row { display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 14px; font-weight: 600; color: var(--base-dark); }
    .crs-show .course-progress { height: 8px; margin-bottom: 20px; border-radius: 8px; background: var(--base-grey); overflow: hidden; }
    .crs-show .course-progress span { display: block; height: 100%; background: var(--base-skin); border-radius: 8px; }
    .crs-show .crs-buy-form { margin: 0; }
    .crs-show .crs-side .prt-btn.crs-btn-block { display: flex; width: 100%; align-items: center; justify-content: center; gap: 10px; cursor: pointer; font-family: var(--base-headingfont); padding: 17px 24px !important; }
    .crs-show .crs-side-secure { display: flex; align-items: center; justify-content: center; gap: 8px; margin: 16px 0 0; color: #8a96ab; font-size: 13px; }

    @media (max-width: 991px) {
        .crs-show .crs-main.prt-row { padding: 60px 0 70px; }
        .crs-show .crs-side { position: static; margin-bottom: 20px; }
    }
    @media (max-width: 575px) {
        .crs-show .crs-learn { padding: 26px 20px 22px; }
        .crs-show .lesson-list-item { padding: 14px 14px; gap: 10px; }
        .crs-show .lesson-num { width: 38px; height: 38px; font-size: 14px; }
        .crs-show .lesson-title { font-size: 15px; }
        .crs-show .crs-price { font-size: 34px; }
    }
</style>
@endpush

@section('contents')
<div class="crs-show">
@include('frontend.partials.page-banner', [
    'title' => $course->title,
    'subtitle' => $course->activeLessons->count() . ' ' . ($course->activeLessons->count() == 1 ? 'lesson' : 'lessons') . ' · Learn at your own pace · Lifetime access',
    'crumbs' => ['Courses' => route('frontend.courses.index')],
    'crumb' => 'Course details',
])

<section class="prt-row crs-main clearfix">
    <div class="container">
        @if(session('error'))<div class="crs-alert is-error"><i class="fas fa-circle-exclamation"></i><div>{{ session('error') }}</div></div>@endif
        @if(session('success'))<div class="crs-alert is-success"><i class="fas fa-circle-check"></i><div>{{ session('success') }}</div></div>@endif

        <div class="row g-4 g-xl-5">
            <div class="col-lg-8 order-2 order-lg-1">
                <div class="crs-block wow fadeInUp">
                    <div class="section-title-block">
                        <div class="subtitle-wrapper"><div class="subtitle"><h2>Overview</h2></div></div>
                        <div class="section-title"><h3 class="title">About this <span>course</span></h3></div>
                    </div>
                    <div class="crs-desc"><p>{!! nl2br(e($course->description)) !!}</p></div>
                </div>

                <div class="crs-block crs-learn wow fadeInUp">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="about-featured-icon-box-inner d-flex">
                                <div class="prt-icon-box"><i class="flaticon-check-box"></i></div>
                                <div class="about-featured-content"><h4>Step-by-step lessons</h4><p>A structured path from the basics to confident, practical skills.</p></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="about-featured-icon-box-inner d-flex">
                                <div class="prt-icon-box"><i class="flaticon-check-box"></i></div>
                                <div class="about-featured-content"><h4>Learn at your own pace</h4><p>Study whenever it suits you, on desktop or mobile.</p></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="about-featured-icon-box-inner d-flex">
                                <div class="prt-icon-box"><i class="flaticon-check-box"></i></div>
                                <div class="about-featured-content"><h4>Track your progress</h4><p>Completed lessons are saved so you never lose your place.</p></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="about-featured-icon-box-inner d-flex">
                                <div class="prt-icon-box"><i class="flaticon-check-box"></i></div>
                                <div class="about-featured-content"><h4>Lifetime access</h4><p>Enrol once and come back to the material anytime.</p></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="crs-block wow fadeInUp" id="curriculum">
                    <div class="crs-curr-head">
                        <div class="section-title-block">
                            <div class="subtitle-wrapper"><div class="subtitle"><h2>Curriculum</h2></div></div>
                            <div class="section-title"><h3 class="title">Course <span>curriculum</span></h3></div>
                        </div>
                        <span class="crs-pill"><i class="fas fa-list-ul"></i> {{ $course->activeLessons->count() }} {{ $course->activeLessons->count() == 1 ? 'lesson' : 'lessons' }}</span>
                    </div>

                    @forelse($course->activeLessons as $i => $lesson)
                        <div class="lesson-list-item {{ $lesson->is_preview ? 'lesson-preview' : '' }}">
                            <div class="d-flex align-items-center gap-3">
                                <span class="lesson-num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                <div>
                                    <div class="lesson-title">{{ $lesson->title }}</div>
                                    @if($lesson->is_preview || $lesson->duration_minutes)
                                        <div class="lesson-meta">
                                            @if($lesson->is_preview)<span class="lesson-tag">Preview</span>@endif
                                            @if($lesson->duration_minutes)<span><i class="far fa-clock me-1"></i>{{ $lesson->duration_minutes }} min</span>@endif
                                        </div>
                                    @endif
                                </div>
                            </div>
                            @if($enrollment || $lesson->is_preview)
                                <span class="lesson-lock open" title="Unlocked"><i class="fas fa-unlock"></i></span>
                            @else
                                <span class="lesson-lock" title="Locked"><i class="fas fa-lock"></i></span>
                            @endif
                        </div>
                    @empty
                        <div class="crs-curr-empty">Lessons will be added soon.</div>
                    @endforelse
                </div>
            </div>

            <div class="col-lg-4 order-1 order-lg-2">
                <div class="crs-side wow fadeInUp">
                    <div class="crs-side-card">
                        <div class="crs-side-thumb">
                            @if($course->thumbnail)
                                <img src="{{ asset_image('assets/images/courses/'.$course->thumbnail) }}" alt="{{ $course->title }}">
                            @else
                                <div class="crs-thumb-empty"><i class="fas fa-graduation-cap"></i></div>
                            @endif
                        </div>

                        <div class="crs-side-body">
                            <div class="crs-price {{ $course->isFree() ? 'is-free' : '' }}">
                                @if($course->isFree()) Free @else ৳{{ number_format($course->price, 0) }} @endif
                            </div>
                            <small class="crs-price-note">{{ $course->isFree() ? 'Enrol at no cost' : 'One-time payment' }}</small>

                            <ul class="crs-side-list list-unstyled">
                                <li><i class="flaticon-check-box"></i>{{ $course->activeLessons->count() }} {{ $course->activeLessons->count() == 1 ? 'lesson' : 'lessons' }}</li>
                                <li><i class="flaticon-check-box"></i>Learn at your own pace</li>
                                <li><i class="flaticon-check-box"></i>Track your progress</li>
                                <li><i class="flaticon-check-box"></i>Lifetime access</li>
                            </ul>

                            @auth
                                @if($enrollment)
                                    <div class="crs-progress-row">
                                        <span>Your progress</span><span>{{ $enrollment->progress_percent }}%</span>
                                    </div>
                                    <div class="course-progress"><span style="width: {{ $enrollment->progress_percent }}%"></span></div>
                                    <a href="{{ route('user.courses.learn', $course) }}" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor crs-btn-block">
                                        <i class="fas fa-play"></i> Start course
                                    </a>
                                @else
                                    <form action="{{ route('frontend.courses.buy', $course) }}" method="POST" class="crs-buy-form">
                                        @csrf
                                        <button type="submit" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor crs-btn-block">
                                            {{ $course->isFree() ? 'Enrol for free' : 'Buy now' }} <i class="ti-arrow-right"></i>
                                        </button>
                                    </form>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor crs-btn-block">Log in to buy <i class="ti-arrow-right"></i></a>
                            @endauth

                            <p class="crs-side-secure"><i class="fas fa-shield-halved"></i> Secure checkout &amp; instant access</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

</div>
@endsection
