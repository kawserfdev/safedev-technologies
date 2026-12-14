@extends('layouts.admin')

@section('content')
<div class="content-area adm-pro">

    @include('admin.partials.pro-hero', [
        'icon' => 'fas fa-image',
        'title' => __('Website Logo'),
        'subtitle' => __('Upload header, footer and OG banner logos'),
        'breadcrumbs' => [
            ['label' => __('Dashboard'), 'url' => route('admin.dashboard')],
            ['label' => __('General Settings'), 'url' => null],
            ['label' => __('Website Logo'), 'url' => null],
        ],
    ])

    @include('includes.admin.form-both')

    <div class="adm-panel">
        <div class="adm-panel__head">
            <h3 class="adm-panel__title"><i class="fas fa-image"></i> {{ __('Logo Uploads') }}</h3>
        </div>
        <div class="adm-panel__body">
            <div class="add-logo-area">
                <div class="row justify-content-center">
                    <div class="col-xl-4 col-md-6 mb-4">
                        <div class="special-box bg-gray">
                            <div class="heading-area">
                                <h4 class="title">{{ __('Header Logo') }}</h4>
                            </div>
                            <form class="uplogo-form" id="geniusform" action="{{ route('admin.generalsettings.update') }}" method="POST" enctype="multipart/form-data">
                                {{ csrf_field() }}
                                <div class="currrent-logo">
                                    <img src="{{ $data->logo ? asset_image('assets/images/logo/'.$data->logo) : asset_image('assets/images/noimage.png') }}" alt="">
                                </div>
                                <div class="set-logo">
                                    @include('admin.partials.media-picker-field', [
                                        'name' => 'logo',
                                        'folder' => 'logo',
                                        'inputClass' => 'img-upload1',
                                        'previewUrl' => $data->logo ? asset_image('assets/images/logo/'.$data->logo) : null,
                                    ])
                                </div>
                                <div class="submit-area mb-4">
                                    <button type="submit" class="submit-btn">{{ __('Save') }}</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="col-xl-4 col-md-6 mb-4">
                        <div class="special-box bg-gray">
                            <div class="heading-area">
                                <h4 class="title">{{ __('Footer Logo') }}</h4>
                            </div>
                            <div class="gocover"></div>
                            <form class="uplogo-form" id="geniusform" action="{{ route('admin.generalsettings.update') }}" method="POST" enctype="multipart/form-data">
                                {{ csrf_field() }}
                                <div class="currrent-logo">
                                    <img src="{{ $data->footer_logo ? asset_image('assets/images/logo/'.$data->footer_logo) : asset_image('assets/images/noimage.png') }}" alt="">
                                </div>
                                <div class="set-logo">
                                    @include('admin.partials.media-picker-field', [
                                        'name' => 'footer_logo',
                                        'folder' => 'logo',
                                        'inputClass' => 'img-upload1',
                                        'previewUrl' => $data->footer_logo ? asset_image('assets/images/logo/'.$data->footer_logo) : null,
                                    ])
                                </div>
                                <div class="submit-area mb-4">
                                    <button type="submit" class="submit-btn">{{ __('Save') }}</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="col-xl-4 col-md-6 mb-4">
                        <div class="special-box bg-gray">
                            <div class="heading-area">
                                <h4 class="title">{{ __('OG Baner') }}</h4>
                            </div>
                            <div class="gocover"></div>
                            <form class="uplogo-form" id="geniusform" action="{{ route('admin.generalsettings.update') }}" method="POST" enctype="multipart/form-data">
                                {{ csrf_field() }}
                                <div class="currrent-logo">
                                    <img src="{{ $data->og_baner ? asset_image('assets/images/logo/'.$data->og_baner) : asset_image('assets/images/noimage.png') }}" alt="">
                                </div>
                                <div class="set-logo">
                                    @include('admin.partials.media-picker-field', [
                                        'name' => 'og_baner',
                                        'folder' => 'logo',
                                        'inputClass' => 'img-upload1',
                                        'previewUrl' => $data->og_baner ? asset_image('assets/images/logo/'.$data->og_baner) : null,
                                    ])
                                </div>
                                <div class="submit-area mb-4">
                                    <button type="submit" class="submit-btn">{{ __('Save') }}</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
