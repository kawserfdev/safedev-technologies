@extends('layouts.front')
@section('title', 'Online Courses')

@push('styles')
<style>
    .crs-index .crs-features.prt-row { padding: 55px 0 40px; }
    .crs-index .crs-features .featured-icon-box { height: calc(100% - 30px); }
    .crs-index .crs-features .featured-icon .prt-icon i,
    .crs-index .crs-features .featured-icon > i { display: inline-block; color: #fff; font-size: 28px; line-height: 60px; transition: transform .8s; }
    .crs-index .crs-features .featured-icon-box:hover .featured-icon > i { transform: rotateY(360deg); }
    .crs-index .crs-features .featured-dec p { margin: 0; color: #5b6880; }

    .crs-index .crs-head { margin-bottom: 40px; }
    .crs-index .crs-head .section-desc { border: 0; padding: 0; max-width: 640px; margin: 0 auto; }
    .crs-index .crs-card.featured-imagebox-post.style3 { height: 100%; align-items: stretch; gap: 0; padding: 18px 18px 24px; border: 1px solid #e3e8f0; border-radius: 24px; box-shadow: 0 14px 40px rgba(0, 23, 70, .06); transition: transform .35s ease, box-shadow .35s ease, border-color .35s ease; }
    .crs-index .crs-card.featured-imagebox-post.style3:hover { margin: 0; transform: translateY(-6px); border-color: color-mix(in srgb, var(--base-skin) 30%, #fff); box-shadow: 0 24px 54px rgba(0, 23, 70, .12); }
    .crs-index .crs-card .featured-thumbnail { aspect-ratio: 16 / 10; border-radius: 16px; background: var(--base-grey); }
    .crs-index .crs-card .featured-thumbnail img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .crs-index .crs-thumb-empty { width: 100%; height: 100%; display: grid; place-items: center; background: var(--base-dark); color: #fff; font-size: 48px; }
    .crs-index .crs-card .featured-content { display: flex; flex-direction: column; flex: 1; padding: 22px 8px 0; }
    .crs-index .crs-card .featured-content .post-meta { align-self: flex-start; color: var(--base-dark); border-color: #d6deeb; }
    .crs-index .crs-card .featured-content .post-meta i { color: var(--base-skin); margin-right: 6px; }
    .crs-index .crs-card .featured-content .post-title h3 a { -webkit-line-clamp: 2; }
    .crs-index .crs-card .crs-excerpt { margin: 12px 0 0; color: #5b6880; font-size: 15px; line-height: 1.7; }
    .crs-index .crs-card .crs-foot { margin-top: auto; padding-top: 20px; margin-bottom: 0; border-top: 1px solid #e9edf4; display: flex; align-items: center; justify-content: space-between; gap: 12px; }
    .crs-index .crs-card .crs-body { flex: 1; padding-bottom: 22px; }
    .crs-index .crs-price { font-family: var(--base-headingfont); font-size: 26px; font-weight: 700; line-height: 1; color: var(--base-dark); }
    .crs-index .crs-price small { display: block; margin-top: 6px; font-size: 12px; font-weight: 500; color: #8a96ab; text-transform: uppercase; letter-spacing: .5px; }
    .crs-index .crs-price.is-free { color: #1a8a4c; }
    .crs-index .crs-foot .prt-btn { padding: 13px 22px 14px; white-space: nowrap; }
    .crs-index .crs-foot .prt-btn i { margin-left: 8px; }

    .crs-index .crs-empty { max-width: 560px; margin: 0 auto; padding: 50px 30px; text-align: center; background: var(--base-grey); border-radius: 24px; }
    .crs-index .crs-empty-icon { width: 76px; height: 76px; margin: 0 auto 20px; display: grid; place-items: center; border-radius: 20px; background: var(--base-skin); color: #fff; font-size: 32px; }
    .crs-index .crs-empty h3 { color: var(--base-dark); font-size: 24px; }
    .crs-index .crs-empty p { color: #5b6880; margin: 0; }

    .crs-index .crs-steps .prt-step-thumbnail { width: 100px; height: 100px; display: grid; place-items: center; background: #fff; box-shadow: 0 10px 30px rgba(0, 23, 70, .08); }
    .crs-index .crs-steps .prt-step-thumbnail i { font-size: 40px; line-height: 1; color: var(--base-skin); }
    .crs-index .crs-steps .prt-step-desc p { margin: 0; color: #5b6880; }

    @media (max-width: 991px) {
        .crs-index .crs-head { margin-bottom: 30px; }
    }
    @media (max-width: 575px) {
        .crs-index .crs-card.featured-imagebox-post.style3 { padding: 14px 14px 20px; }
        .crs-index .crs-price { font-size: 22px; }
    }
</style>
@endpush

@section('contents')
<div class="crs-index">
@include('frontend.partials.page-banner', [
    'title' => 'Online [courses]',
    'subtitle' => 'Enrol, learn at your own pace and complete practical courses taught by industry experts.',
    'crumb' => 'Courses',
])

<section class="prt-row crs-features bg-base-grey clearfix">
    <div class="container">
        <div class="row wow fadeInUp">
            <div class="col-lg-4 col-md-6">
                <div class="featured-icon-box d-flex">
                    <div class="featured-icon"><i class="flaticon-expertise"></i></div>
                    <div class="featured-content">
                        <div class="featured-title"><h2>Expert instructors</h2></div>
                        <div class="featured-dec"><p>Learn from professionals who use these skills every day.</p></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="featured-icon-box d-flex">
                    <div class="featured-icon"><i class="flaticon-clock"></i></div>
                    <div class="featured-content">
                        <div class="featured-title"><h2>Learn at your own pace</h2></div>
                        <div class="featured-dec"><p>Watch lessons whenever it suits you, on any device.</p></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-12">
                <div class="featured-icon-box d-flex">
                    <div class="featured-icon"><i class="flaticon-medal"></i></div>
                    <div class="featured-content">
                        <div class="featured-title"><h2>Lifetime access</h2></div>
                        <div class="featured-dec"><p>Pay once and keep access to every lesson forever.</p></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="prt-row crs-list clearfix" id="courses">
    <div class="container">
        <div class="row wow fadeInUp">
            <div class="col-lg-12">
                <div class="crs-head section-title-block text-center">
                    <div class="subtitle-wrapper"><div class="subtitle"><h2>Learn with us</h2></div></div>
                    <div class="section-title"><h3 class="title">Build real-world <span>skills</span></h3></div>
                    <div class="section-desc"><p class="m-0">Choose a course, get instant access and track your progress lesson by lesson.</p></div>
                </div>
            </div>
        </div>

        <div class="row g-4 wow fadeInUp">
            @forelse($courses as $course)
            <div class="col-md-6 col-lg-4">
                <div class="featured-imagebox featured-imagebox-post style3 crs-card">
                    <div class="featured-thumbnail">
                        @if($course->thumbnail)
                            <img src="{{ asset_image('assets/images/courses/'.$course->thumbnail) }}" alt="{{ $course->title }}" loading="lazy">
                        @else
                            <div class="crs-thumb-empty"><i class="fas fa-graduation-cap"></i></div>
                        @endif
                        <div class="prt-btn-waprre"><a href="{{ route('frontend.courses.show', $course) }}" aria-label="{{ $course->title }}"></a></div>
                    </div>
                    <div class="featured-content">
                        <div class="crs-body">
                            <div class="post-header">
                                <div class="post-meta">
                                    <span class="prt-meta-line"><i class="fas fa-play-circle"></i>{{ $course->active_lessons_count }} {{ $course->active_lessons_count == 1 ? 'lesson' : 'lessons' }}</span>
                                </div>
                                <div class="post-title featured-title"><h3><a href="{{ route('frontend.courses.show', $course) }}">{{ $course->title }}</a></h3></div>
                            </div>
                            <p class="crs-excerpt">{{ \Illuminate\Support\Str::limit(strip_tags($course->description), 100) }}</p>
                        </div>
                        <div class="crs-foot">
                            <div class="crs-price {{ $course->isFree() ? 'is-free' : '' }}">
                                @if($course->isFree()) Free @else ৳{{ number_format($course->price, 0) }} @endif
                                <small>{{ $course->isFree() ? 'No cost' : 'One-time' }}</small>
                            </div>
                            <a href="{{ route('frontend.courses.show', $course) }}" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor">View details<i class="ti-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="crs-empty">
                    <div class="crs-empty-icon"><i class="fas fa-graduation-cap"></i></div>
                    <h3>No courses yet</h3>
                    <p>No courses have been added yet. Please check back soon.</p>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</section>

<section class="prt-row step-section crs-steps bg-base-grey clearfix">
    <div class="prt-step-overly"></div>
    <div class="container">
        <div class="row wow fadeInUp">
            <div class="col-lg-6">
                <div class="step-section-title">
                    <div class="section-title-block">
                        <div class="subtitle-wrapper"><div class="subtitle"><h2>How it works</h2></div></div>
                        <div class="section-title"><h3 class="title">Start learning in <span>three steps</span></h3></div>
                        <div class="step-desc pb-15"><p>Getting started is simple. Pick the course that matches your goals, enrol securely online and start your first lesson right away. Your progress is saved automatically.</p></div>
                        <div class="step-btn">
                            <a href="#courses" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-darkcolor">Browse courses</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 pl-95 res-991-pl-15 res-1199-pl-50 res-991-mt-50 m-auto mt-0 mb-0">
                <div class="row">
                    @foreach ([
                        ['icon' => 'flaticon-search', 'title' => 'Choose a course', 'text' => 'Browse the catalogue and open any course to see its full curriculum.'],
                        ['icon' => 'flaticon-badge-dollar', 'title' => 'Enrol securely', 'text' => 'Join free courses instantly or pay once through our secure checkout.'],
                        ['icon' => 'flaticon-laptop', 'title' => 'Learn & track progress', 'text' => 'Watch lessons from your dashboard and pick up exactly where you left off.'],
                    ] as $i => $step)
                    <div class="col-lg-12 col-md-6 col-sm-12 {{ $loop->last ? '' : 'res-991-mb-10' }}">
                        <div class="step-content-box">
                            <div class="prt-stepbox {{ $i % 2 === 0 ? 'ml-120 res-1199-ml-50 res-991-ml-0' : '' }} {{ $loop->last ? '' : 'mb-50 res-991-mb-30' }} res-991-ml-20">
                                <div class="prt-stepbox-content">
                                    <div class="prt-left-content-box pr-20">
                                        <div class="process-num"><span class="number"></span></div>
                                        <div class="prt-step-thumbnail"><i class="{{ $step['icon'] }}"></i></div>
                                    </div>
                                    <div class="prt-step-content-box">
                                        <div class="prt-box-title"><h2>{{ $step['title'] }}</h2></div>
                                        <div class="prt-step-desc"><p>{{ $step['text'] }}</p></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

</div>
@endsection
