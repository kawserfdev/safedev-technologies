@extends('layouts.admin')
@section('content')
<div class="content-area adm-pro">
    @include('admin.partials.pro-hero', [
        'icon' => 'fas fa-play-circle',
        'title' => $course->title,
        'subtitle' => __('Course Lessons'),
        'breadcrumbs' => [
            ['label' => __('Courses'), 'url' => route('admin.courses.index')],
            ['label' => $course->title, 'url' => null],
        ],
        'action' => ['type' => 'link', 'url' => route('admin.courses.lessons.create', $course), 'label' => 'Add Lesson', 'icon' => 'fas fa-plus'],
    ])
    @include('includes.admin.form-success')
    <div class="adm-panel">
        <div class="adm-panel__body">
            <div class="table-responsiv px-3 pb-3">
                <table class="table table-hover w-100">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Video</th>
                            <th>Preview</th>
                            <th>Status</th>
                            <th class="text-right">Options</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lessons as $lesson)
                        <tr>
                            <td>{{ $lesson->sort_order }}</td>
                            <td><strong>{{ $lesson->title }}</strong></td>
                            <td>{{ $lesson->video_url ? 'Yes' : '—' }}</td>
                            <td>@if($lesson->is_preview)<span class="badge badge-info">Preview</span>@else — @endif</td>
                            <td>@if($lesson->status)<span class="badge badge-success">Active</span>@else<span class="badge badge-secondary">Hidden</span>@endif</td>
                            <td class="text-right">
                                <a href="{{ route('admin.courses.lessons.edit', [$course, $lesson]) }}" class="btn btn-sm btn-primary">Edit</a>
                                <a href="{{ route('admin.courses.lessons.destroy', [$course, $lesson]) }}" class="btn btn-sm btn-danger" onclick="return confirm('Delete lesson?')">Delete</a>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">No lessons yet. Add your first lesson.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
