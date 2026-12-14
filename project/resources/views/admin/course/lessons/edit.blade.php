@extends('layouts.admin')
@section('content')
<div class="content-area adm-pro">
    @include('admin.partials.pro-hero', [
        'title' => 'Edit Lesson',
        'breadcrumbs' => [
            ['label' => 'Courses', 'url' => route('admin.courses.index')],
            ['label' => $course->title, 'url' => route('admin.courses.lessons.index', $course)],
            ['label' => $lesson->title, 'url' => null],
        ],
    ])
    <div class="adm-panel"><div class="adm-panel__body p-4">
        <form action="{{ route('admin.courses.lessons.update', [$course, $lesson]) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.course.lessons.partials.form', ['lesson' => $lesson])
            <button type="submit" class="btn btn-primary">Update Lesson</button>
        </form>
    </div></div>
</div>
@endsection
