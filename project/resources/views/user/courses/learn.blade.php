@extends('layouts.dashboard')
@section('title', $course->title . ' — Learn')

@push('styles')
<style>
    .learn-page .learn-progress-box { min-width: 220px; }
    .learn-page .learn-progress-box .crs-progress-row { display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 6px; }
    .learn-page .video-wrap { position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; border-radius: 12px; background: #000; margin-bottom: 22px; }
    .learn-page .video-wrap iframe { position: absolute; inset: 0; width: 100%; height: 100%; border: 0; }
    .learn-page .lesson-content { color: var(--db-text); line-height: 1.75; }
    .learn-page .learn-sidebar { position: sticky; top: 96px; }
    .learn-page .learn-sidebar .db-card-body { max-height: calc(100vh - 220px); overflow-y: auto; padding: 10px; }
    .learn-page .learn-lesson-link { display: flex; align-items: flex-start; gap: 10px; padding: 10px 12px; margin-bottom: 4px; border-radius: 10px; border: 1px solid transparent; color: var(--db-text); font-size: 14px; transition: background .18s; }
    .learn-page .learn-lesson-link:hover { background: #f4f6fb; color: var(--db-text); }
    .learn-page .learn-lesson-link .num { flex-shrink: 0; width: 24px; height: 24px; border-radius: 50%; display: grid; place-items: center; background: #eef1f6; color: var(--db-muted); font-size: 12px; font-weight: 700; }
    .learn-page .learn-lesson-link.done .num { background: var(--db-success-50); color: var(--db-success); }
    .learn-page .learn-lesson-link.active { background: var(--db-brand-50); border-color: #c9d8f5; color: var(--db-brand); font-weight: 600; }
    .learn-page .learn-lesson-link.active .num { background: var(--db-brand); color: #fff; }
    @media (max-width: 991.98px) {
        .learn-page .learn-sidebar { position: static; }
        .learn-page .learn-sidebar .db-card-body { max-height: 360px; }
    }
</style>
@endpush

@section('contents')
<div class="learn-page">

    <div class="db-page-head">
        <div>
            <nav class="db-breadcrumb">
                <a href="{{ route('user.courses.index') }}"><i class="fa-solid fa-arrow-left"></i> My Courses</a>
            </nav>
            <h2>{{ $course->title }}</h2>
            <p>{{ count($completedIds) }} of {{ $lessons->count() }} lessons completed</p>
        </div>
        <div class="learn-progress-box">
            <div class="crs-progress-row">
                <span class="db-muted">Course progress</span>
                <strong class="text-success">{{ $enrollment->progress_percent }}% complete</strong>
            </div>
            <div class="db-progress"><span style="width:{{ $enrollment->progress_percent }}%"></span></div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8 order-1">
            <div class="db-card">
                <div class="db-card-head">
                    <h3><i class="fa-solid fa-circle-play"></i> {{ $lesson->title }}</h3>
                    @php $isDone = in_array($lesson->id, $completedIds, true); @endphp
                    @if($isDone)
                        <span class="db-badge success">Completed</span>
                    @endif
                </div>
                <div class="db-card-body">
                    @if($embed = $lesson->videoEmbedUrl())
                        <div class="video-wrap">
                            <iframe src="{{ $embed }}" allowfullscreen loading="lazy"></iframe>
                        </div>
                    @endif

                    @if($lesson->content)
                        <div class="lesson-content">{!! nl2br(e($lesson->content)) !!}</div>
                    @endif

                    @if(!$embed && !$lesson->content)
                        <p class="db-muted mb-0">This lesson has no content yet.</p>
                    @endif
                </div>
                <div class="db-card-foot d-flex flex-wrap justify-content-between align-items-center gap-2">
                    @if(!$isDone)
                    <span class="db-muted small">Finished this lesson? Mark it as complete to continue.</span>
                    <form action="{{ route('user.courses.lesson.complete', [$course, $lesson]) }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="db-btn success">
                            <i class="fa-solid fa-check"></i> Mark as Complete
                        </button>
                    </form>
                    @else
                    <span class="text-success fw-semibold"><i class="fa-solid fa-circle-check me-1"></i> You have completed this lesson.</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4 order-2">
            <div class="db-card learn-sidebar">
                <div class="db-card-head">
                    <div>
                        <h3><i class="fa-solid fa-list-ul"></i> Course Content</h3>
                        <p>{{ $lessons->count() }} lessons</p>
                    </div>
                </div>
                <div class="db-card-body">
                    @foreach($lessons as $i => $item)
                        @php $done = in_array($item->id, $completedIds, true); @endphp
                        <a href="{{ route('user.courses.learn.lesson', [$course, $item]) }}"
                           class="learn-lesson-link {{ $item->id === $lesson->id ? 'active' : '' }} {{ $done ? 'done' : '' }}">
                            <span class="num">
                                @if($done)<i class="fa-solid fa-check"></i>@else{{ $i + 1 }}@endif
                            </span>
                            <span>{{ $item->title }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
