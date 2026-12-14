@extends('layouts.admin')

@section('content')
<div class="content-area adm-pro">

    @include('admin.partials.pro-hero', [
        'icon' => 'fas fa-newspaper',
        'title' => __('Edit Post'),
        'subtitle' => $data->title,
        'breadcrumbs' => [
            ['label' => __('Dashboard'), 'url' => route('admin.dashboard')],
            ['label' => __('Blog'), 'url' => route('admin.blog.index')],
            ['label' => __('Edit Post'), 'url' => null],
        ],
    ])

    @include('includes.admin.form-error')
    @include('includes.admin.form-success')

    <div class="adm-panel">
        <div class="adm-panel__head">
            <h3 class="adm-panel__title"><i class="fas fa-edit"></i> {{ __('Post Details') }}</h3>
        </div>
        <div class="adm-panel__body">
            <div class="product-description">
                <div class="body-area">
                    <form action="{{ route('admin.blog.update', $data->id) }}" method="POST" enctype="multipart/form-data">
                        @method('PUT')
                        @include('admin.blog._form')
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
