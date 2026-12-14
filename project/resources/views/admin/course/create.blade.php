@extends('layouts.admin')
@section('content')
<div class="content-area adm-pro">
    @include('admin.partials.pro-hero', [
        'icon' => 'fas fa-graduation-cap',
        'title' => __('Add Course'),
        'breadcrumbs' => [
            ['label' => __('Courses'), 'url' => route('admin.courses.index')],
            ['label' => __('Add'), 'url' => null],
        ],
    ])
    <div class="adm-panel">
        <div class="adm-panel__body p-4">
            <form action="{{ route('admin.courses.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @include('admin.course.partials.form')
                <button type="submit" class="btn btn-primary">Save Course</button>
            </form>
        </div>
    </div>
</div>
@endsection
