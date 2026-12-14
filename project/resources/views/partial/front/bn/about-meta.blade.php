    {{-- About page meta tags --}}
    <title>About Us - {{ $gs->title }}</title>
    <meta name="description" content="{{ $gs->title }} is an IT services company in Bangladesh. Our experienced team delivers web design, software development and digital marketing services.">
    <meta name="keywords" content="about us, about {{ $gs->title }}, IT company Bangladesh, web design agency, safedev-technologies, creativedesign.com.bd">
    <meta name="author" content="{{ $gs->title }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:title" content="About Us - {{ $gs->title }}" />
    <meta property="og:description" content="Meet the team behind {{ $gs->title }}: skilled people, on-time delivery and premium IT services at fair prices." />
    <meta property="og:image" content="https://www.creativedesign.com.bd/assets/images/logo/about.jpg" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:type" content="website" />
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="About Us - {{ $gs->title }}">
    <meta name="twitter:description" content="{{ $gs->title }}, your partner for digital business success.">
    <meta name="twitter:image" content="https://www.creativedesign.com.bd/assets/images/logo/about.jpg">
