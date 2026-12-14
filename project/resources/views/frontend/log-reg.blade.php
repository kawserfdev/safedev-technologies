@extends('layouts.front')
@section('meta')
    <title>Sign In or Register - {{ $gs->title }}</title>
    <meta name="description" content="Sign in to your {{ $gs->title }} account or create a new one to manage your services, invoices and orders.">
    <meta property="og:title" content="Sign In or Register - {{ $gs->title }}" />
    <meta property="og:description" content="Sign in to your account or create a new one to manage your services." />
    <meta property="og:url" content="{{ url()->current() }}" />
@endsection
@section('contents')
@include('partial.front.bn.log-reg-page')
@endsection
