@extends('layouts.admin')
@section('content')
<div class="content-area adm-pro">
    @include('admin.partials.pro-hero', [
        'icon' => 'fas fa-graduation-cap',
        'title' => __('Edit Course'),
        'breadcrumbs' => [
            ['label' => __('Courses'), 'url' => route('admin.courses.index')],
            ['label' => $course->title, 'url' => null],
        ],
        'action' => ['type' => 'link', 'url' => route('admin.courses.lessons.index', $course), 'label' => 'Manage Lessons', 'icon' => 'fas fa-list'],
    ])
    <div class="adm-panel">
        <div class="adm-panel__body p-4">
            <form action="{{ route('admin.courses.update', $course) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('admin.course.partials.form', ['course' => $course])
                <button type="submit" class="btn btn-primary">Update Course</button>
            </form>
        </div>
    </div>
</div>
@endsection
