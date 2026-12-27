@extends('layouts.admin')

@section('content')
<div class="content-area adm-pro">

    @include('admin.partials.pro-hero', [
        'icon' => 'fas fa-network-wired',
        'title' => __('Nameservers'),
        'subtitle' => __('Nameservers customers point their domain to for hosted (subscription) services'),
        'breadcrumbs' => [
            ['label' => __('Dashboard'), 'url' => route('admin.dashboard')],
            ['label' => __('Nameservers'), 'url' => null],
        ],
    ])

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(isset($errors) && $errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0 pl-3">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <div class="adm-panel">
        <div class="adm-panel__head">
            <h3 class="adm-panel__title"><i class="fas fa-server"></i> {{ __('Our Nameservers') }}</h3>
        </div>
        <div class="adm-panel__body">
            <form action="{{ route('admin.nameservers.update') }}" method="POST">
                @csrf
                <div class="row mb-4">
                    <div class="col-lg-3 text-right"><h4 class="heading">{{ __('Nameserver 1') }} *</h4></div>
                    <div class="col-lg-6">
                        <input type="text" class="form-control" name="nameserver1" value="{{ old('nameserver1', $ns1) }}" placeholder="ns1.safedevtech.com" required maxlength="255">
                    </div>
                </div>
                <div class="row mb-4">
                    <div class="col-lg-3 text-right"><h4 class="heading">{{ __('Nameserver 2') }}</h4></div>
                    <div class="col-lg-6">
                        <input type="text" class="form-control" name="nameserver2" value="{{ old('nameserver2', $ns2) }}" placeholder="ns2.safedevtech.com" maxlength="255">
                    </div>
                </div>
                <div class="row mb-4">
                    <div class="col-lg-3"></div>
                    <div class="col-lg-6">
                        <small class="text-muted d-block mb-3">
                            সাবস্ক্রিপশন সার্ভিস কেনার পর কাস্টমার সেটআপ পেজ, ইমেইল ও My services-এ এই নেমসার্ভার দেখবে।
                            কোনো প্রোডাক্টে আলাদা নেমসার্ভার দেওয়া থাকলে সেই প্রোডাক্টে সেটাই দেখাবে।
                        </small>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> {{ __('Save') }}</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
