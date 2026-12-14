@extends('layouts.admin')
@section('content')
<div class="content-area adm-pro">
    @include('admin.partials.pro-hero', [
        'icon' => 'fas fa-graduation-cap',
        'title' => __('Courses'),
        'subtitle' => __('Manage online courses'),
        'breadcrumbs' => [
            ['label' => __('Dashboard'), 'url' => route('admin.dashboard')],
            ['label' => __('Courses'), 'url' => null],
        ],
        'action' => ['type' => 'link', 'url' => route('admin.courses.create'), 'label' => __('Add Course'), 'icon' => 'fas fa-plus'],
    ])
    @include('includes.admin.form-success')
    <div class="adm-panel">
        <div class="adm-panel__body">
            <div class="table-responsiv px-3 pb-3">
                <table class="table table-hover w-100">
                    <thead>
                        <tr>
                            <th>{{ __('Course') }}</th>
                            <th>{{ __('Price') }}</th>
                            <th>{{ __('Lessons') }}</th>
                            <th>{{ __('Status') }}</th>
                            <th class="text-right">{{ __('Options') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($courses as $course)
                        <tr>
                            <td>
                                <strong>{{ $course->title }}</strong>
                                <div class="text-muted small">{{ $course->slug }}</div>
                            </td>
                            <td>
                                @if($course->isFree())
                                    <span class="badge badge-success">Free</span>
                                @else
                                    ৳{{ number_format($course->price, 0) }}
                                @endif
                            </td>
                            <td>{{ $course->lessons_count }}</td>
                            <td>
                                @if($course->status)
                                    <span class="badge badge-success">Active</span>
                                @else
                                    <span class="badge badge-secondary">Hidden</span>
                                @endif
                            </td>
                            <td class="text-right">
                                <a href="{{ route('admin.courses.lessons.index', $course) }}" class="btn btn-sm btn-info">Lessons</a>
                                <a href="{{ route('admin.courses.edit', $course) }}" class="btn btn-sm btn-primary">Edit</a>
                                <a href="{{ route('admin.courses.destroy', $course) }}" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</a>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">No courses yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
