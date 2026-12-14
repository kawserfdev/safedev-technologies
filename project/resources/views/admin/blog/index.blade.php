@extends('layouts.admin')

@section('content')
<div class="content-area adm-pro">

    @include('admin.partials.pro-hero', [
        'icon' => 'fas fa-newspaper',
        'title' => __('Blog'),
        'subtitle' => __('Manage blog posts shown on the website'),
        'breadcrumbs' => [
            ['label' => __('Dashboard'), 'url' => route('admin.dashboard')],
            ['label' => __('Blog'), 'url' => route('admin.blog.index')],
        ],
        'action' => [
            'type' => 'link',
            'url' => route('admin.blog.create'),
            'label' => __('Add New Post'),
            'icon' => 'fas fa-plus',
        ],
    ])

    @include('includes.admin.form-error')
    @include('includes.admin.form-success')
    @include('includes.admin.form-both')

    <div class="adm-panel">
        <div class="adm-panel__head">
            <h3 class="adm-panel__title"><i class="fas fa-list"></i> {{ __('All Posts') }}</h3>
        </div>
        <div class="adm-panel__body">
            <div class="table-responsiv px-3 pb-3">
                <table class="table table-hover dt-responsive w-100" cellspacing="0">
                    <thead>
                        <tr>
                            <th>{{ __('Image') }}</th>
                            <th>{{ __('Title') }}</th>
                            <th>{{ __('Categories') }}</th>
                            <th>{{ __('Published') }}</th>
                            <th>{{ __('Views') }}</th>
                            <th>{{ __('Status') }}</th>
                            <th class="text-right">{{ __('Options') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($blogs as $data)
                        <tr>
                            <td>
                                <div class="adm-thumb adm-thumb--feature">
                                    <img src="{{ $data->image_url }}" alt="{{ $data->title }}">
                                </div>
                            </td>
                            <td class="font-weight-bold">{{ $data->title }}</td>
                            <td>
                                @foreach($data->category_list as $cat)
                                    <span class="badge badge-info">{{ $cat }}</span>
                                @endforeach
                            </td>
                            <td>{{ optional($data->published_at)->format('d M, Y') }}</td>
                            <td>{{ number_format($data->views) }}</td>
                            <td>
                                @if($data->status)
                                    <span class="badge badge-success">{{ __('Published') }}</span>
                                @else
                                    <span class="badge badge-secondary">{{ __('Draft') }}</span>
                                @endif
                            </td>
                            <td class="text-right">
                                <div class="action-btns">
                                    <a href="{{ $data->url }}" target="_blank" class="btn-action view" title="{{ __('View') }}">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.blog.edit', $data->id) }}" class="btn-action edit" title="{{ __('Edit') }}">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="javascript:;" data-toggle="modal" data-target="#confirm-delete-{{ $data->id }}" class="btn-action delete" title="{{ __('Delete') }}">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </div>
                                @include('admin.partials.delete-row-modal', [
                                    'id' => $data->id,
                                    'action' => route('admin.blog.destroy', $data->id),
                                ])
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
