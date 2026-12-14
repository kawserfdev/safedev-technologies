@extends('layouts.front')

@section('meta')
    <title>Thank you - {{ $order->productDisplayName() }} - {{ $gs->title }}</title>
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('contents')
@include('frontend.partials.page-banner', [
    'title' => 'Thank [you]!',
    'subtitle' => 'Payment verified — your digital product is ready.',
    'crumb' => 'Order complete',
])
@include('partial.front.bn.digital-product-success-page')
@endsection
