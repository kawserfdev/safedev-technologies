@extends('layouts.admin')
@section('content')
<div class="content-area adm-pro">
    @include('admin.partials.pro-hero', [
        'title' => 'Add Lesson',
        'breadcrumbs' => [
            ['label' => 'Courses', 'url' => route('admin.courses.index')],
            ['label' => $course->title, 'url' => route('admin.courses.lessons.index', $course)],
            ['label' => 'Add', 'url' => null],
        ],
    ])
    <div class="adm-panel"><div class="adm-panel__body p-4">
        <form action="{{ route('admin.courses.lessons.store', $course) }}" method="POST">
            @csrf
            @include('admin.course.lessons.partials.form')
            <button type="submit" class="btn btn-primary">Save Lesson</button>
        </form>
    </div></div>
</div>
@endsection
