@extends('layouts.dashboard')
@section('title', 'My Courses')

@push('styles')
<style>
    .crs-page .crs-card { display: flex; flex-direction: column; height: 100%; margin-bottom: 0; overflow: hidden; }
    .crs-page .crs-thumb { aspect-ratio: 16 / 9; background: linear-gradient(135deg, var(--db-navy), var(--db-brand)); display: grid; place-items: center; color: rgba(255,255,255,.85); font-size: 34px; }
    .crs-page .crs-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .crs-page .crs-card .db-card-body { flex: 1; display: flex; flex-direction: column; }
    .crs-page .crs-card h3 { font-size: 16px; margin: 0 0 6px; line-height: 1.4; }
    .crs-page .crs-meta { display: flex; flex-wrap: wrap; gap: 14px; font-size: 13px; color: var(--db-muted); margin-bottom: 16px; }
    .crs-page .crs-progress-row { display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 6px; }
    .crs-page .crs-foot { margin-top: auto; padding-top: 18px; display: flex; justify-content: space-between; align-items: center; gap: 10px; }
    .crs-page .crs-pending li { align-items: center; }
</style>
@endpush

@section('contents')
<div class="crs-page">

    <div class="db-page-head">
        <div>
            <h2>My Courses</h2>
            <p>Your enrolled courses and learning progress.</p>
        </div>
        <div class="db-page-actions">
            <a href="{{ route('frontend.courses.index') }}" class="db-btn outline">
                <i class="fa-solid fa-magnifying-glass"></i> Browse Courses
            </a>
        </div>
    </div>

    @if($pending->isNotEmpty())
    <div class="db-card">
        <div class="db-card-head">
            <div>
                <h3><i class="fa-solid fa-hourglass-half"></i> Pending Payment</h3>
                <p>These courses unlock once the payment is confirmed.</p>
            </div>
        </div>
        <div class="db-card-body py-2">
            <ul class="db-list crs-pending">
                @foreach($pending as $p)
                <li>
                    <span>{{ $p->course->title ?? 'Course' }}</span>
                    <span><span class="db-badge warning">Pending</span></span>
                </li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif

    <div class="row g-4">
        @forelse($enrollments as $enrollment)
        @php $c = $enrollment->course; @endphp
        <div class="col-md-6 col-xl-4">
            <div class="db-card crs-card">
                <div class="crs-thumb">
                    @if($c->thumbnail)
                        <img src="{{ asset_image('assets/images/courses/'.$c->thumbnail) }}" alt="{{ $c->title }}" loading="lazy">
                    @else
                        <i class="fa-solid fa-graduation-cap"></i>
                    @endif
                </div>
                <div class="db-card-body">
                    <h3>{{ $c->title }}</h3>
                    <div class="crs-meta">
                        <span><i class="fa-solid fa-play-circle me-1"></i> {{ $c->active_lessons_count ?? 0 }} lessons</span>
                        @if($enrollment->progress_percent >= 100)
                            <span class="db-badge success">Completed</span>
                        @endif
                    </div>
                    <div class="crs-progress-row">
                        <span class="db-muted">Progress</span>
                        <strong>{{ $enrollment->progress_percent }}% complete</strong>
                    </div>
                    <div class="db-progress"><span style="width:{{ $enrollment->progress_percent }}%"></span></div>
                    <div class="crs-foot">
                        <span class="db-muted small">
                            @if($enrollment->last_accessed_at)
                                Last opened {{ $enrollment->last_accessed_at->diffForHumans() }}
                            @endif
                        </span>
                        <a href="{{ route('user.courses.learn', $c) }}" class="db-btn sm">
                            @if($enrollment->progress_percent >= 100)
                                <i class="fa-solid fa-rotate-left"></i> Review
                            @else
                                <i class="fa-solid fa-play"></i> Continue
                            @endif
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="db-card">
                <div class="db-empty">
                    <div class="db-empty-icon"><i class="fa-solid fa-book-open"></i></div>
                    <h4>No courses yet</h4>
                    <p>Enroll in a course and it will show up here with your progress.</p>
                    <a href="{{ route('frontend.courses.index') }}" class="db-btn">
                        <i class="fa-solid fa-graduation-cap"></i> Browse Courses
                    </a>
                </div>
            </div>
        </div>
        @endforelse
    </div>
</div>
@endsection
