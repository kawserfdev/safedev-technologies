    @php
        $iq ??= app(\App\Services\InqordHomeContent::class);
        $ia ??= fn ($p) => url('assets/inqord/' . $p);
        $about_content = \DB::table('about_section_contents')->first();
        $counters = \DB::table('counters')->get();
        $pricings = \DB::table('pricing_plans')->get();
        $why_choose_us = \DB::table('why_choose_us')->get();
        $teams = \DB::table('teams')->get();
        $testimonials = \DB::table('testimonials')->get();
        $brands = \DB::table('brands')->get();
        $exp = $counters->where('id', 4)->first();
        $counterIcons = ['flaticon-happy', 'flaticon-portfolio', 'flaticon-24-7', 'flaticon-medal'];
        $aboutTitle = $about_content->title ?? 'Learn more about us';
        $titleWords = preg_split('/\s+/', trim($aboutTitle));
        $titleTail = count($titleWords) > 2 ? implode(' ', array_splice($titleWords, -2)) : '';
        $titleHead = implode(' ', $titleWords);
    @endphp

    @include('frontend.partials.page-banner', [
        'title' => 'About [us]',
        'subtitle' => 'A skilled team, on-time delivery and premium services at fair prices.',
        'crumb' => 'About Us',
    ])

    <div class="ab-page">
        <section class="prt-row about-section clearfix bg-base-grey">
            <div class="container">
                @if($why_choose_us->count())
                    <div class="row wow fadeInUp">
                        @foreach($why_choose_us->take(3) as $i => $why)
                            <div class="col-lg-4 col-md-6 {{ ['res-991-mb-15', 'res-991-mb-15 res-767-mt-15', 'res-991-mt-15 res-991-mb-30'][$i] ?? '' }}">
                                <div class="featured-icon-box d-flex">
                                    <div class="featured-icon"><i class="{{ trim(str_replace(['fa-2x', 'text-primary'], '', $why->icon ?: 'fas fa-check')) }}"></i></div>
                                    <div class="featured-content">
                                        <div class="featured-title"><h2>{{ $why->title }}</h2></div>
                                        <div class="featured-dec"><p>{{ $why->description }}</p></div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="row wow fadeInUp">
                    <div class="col-xl-5 col-lg-5 m-auto mt-0 mb-0 pr-22 res-1199-pr-15 text-center">
                        <div class="prt-single-image-wrapper ab-media">
                            @if($about_content && $about_content->image)
                                <img class="img-fluid border-rad_30" src="{{ asset_image('assets/images/about/'.$about_content->image) }}" alt="About {{ $gs->title }}" width="526" height="550">
                            @endif
                            @if($exp)
                                <div class="ab-exp">
                                    <strong>{{ $exp->count_value }}</strong>
                                    <span>{{ $exp->title }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="col-xl-7 col-lg-7 m-auto mt-0 mb-0 res-991-mt-40 pl-30 res-1199-pl-15">
                        <div class="about-content-wrap">
                            <div class="section-title-block">
                                <div class="subtitle-wrapper"><div class="subtitle"><h2>Who we are</h2></div></div>
                                <div class="section-title">
                                    <h3 class="title">{{ $titleHead }} @if($titleTail !== '')<span>{{ $titleTail }}</span>@endif</h3>
                                </div>
                                @if(!empty($about_content->subtitle))
                                    <div class="section-desc"><p class="m-0">{{ $about_content->subtitle }}</p></div>
                                @endif
                            </div>
                            <div class="about-featured-section pt-50 res-991-pt-30">
                                <div class="row">
                                    <div class="col-xl-5 col-lg-6 col-md-5">
                                        <div class="about-featured-icon-box">
                                            @foreach([
                                                ['Custom solutions', 'Websites, e-commerce and business software built around you.'],
                                                ['Growth marketing', 'Result-driven digital marketing and SEO.'],
                                                ['Honest pricing', 'Transparent quotes with no hidden costs.'],
                                            ] as $i => $point)
                                                <div class="about-featured-icon-box-inner {{ $i ? 'pt-20' : '' }} d-flex">
                                                    <div class="prt-icon-box pr-15"><i class="flaticon-check-box"></i></div>
                                                    <div class="about-featured-content">
                                                        <div class="about-featured-title">
                                                            <h4>{{ $point[0] }}</h4>
                                                            <p class="{{ $loop->last ? 'm-0' : '' }}">{{ $point[1] }}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="col-xl-7 col-lg-6 col-md-7 position-relative res-767-pt-30">
                                        <div class="prt-featured-icon-box">
                                            <div class="prt-featured-icon-box-inner">
                                                <div class="prt-iconbox-wrapper">
                                                    <div class="prt-subheading"><h3>Talk to our experts</h3></div>
                                                    <div class="prt-iconbox-inner d-flex pr-20 res-480-p-0">
                                                        <div class="prt-iconbox-icon pr-20 res-480-p-0">
                                                            <div class="prt-box-icon"><i class="flaticon-phone"></i></div>
                                                        </div>
                                                        <div class="prt-iconbox-heading">
                                                            <div class="prt-contact-info"><a href="tel:{{ preg_replace('/[^\d+]/', '', $gs->phone) }}">{{ $gs->phone }}</a></div>
                                                            <div class="prt-content-wrapper"><p class="m-0">Call us for a free project estimate.</p></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="about-img-overly"><img src="{{ $ia('images/single-img-4.png') }}" alt="single-img"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="ab-btns pt-40 res-991-pt-30">
                                <a href="{{ url('/contact') }}" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor">Contact us</a>
                                <a href="{{ url('/freeconsultant') }}" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-darkcolor">Free consultation</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        @if($counters->count())
            <section class="prt-row ab-counter-section bg-base-dark clearfix">
                <div class="container">
                    <div class="row wow fadeInUp">
                        @foreach($counters as $i => $counter)
                            <div class="col-6 col-lg-3 {{ $loop->last ? '' : 'res-991-mb-30' }}">
                                <div class="ab-counter">
                                    <div class="ab-counter-icon"><i class="{{ $counter->icon ?: ($counterIcons[$i % 4]) }}"></i></div>
                                    <strong>{{ $counter->count_value }}</strong>
                                    <span>{{ $counter->title }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        @if($teams->count())
            <section class="prt-row ab-team-section clearfix">
                <div class="container">
                    <div class="row wow fadeInUp">
                        <div class="col-lg-12">
                            <div class="section-title-block text-center pb-20">
                                <div class="subtitle-wrapper"><div class="subtitle"><h2>Our team</h2></div></div>
                                <div class="section-title"><h3 class="title">The people behind <span>your success</span></h3></div>
                            </div>
                        </div>
                    </div>
                    <div class="row justify-content-center wow fadeInUp">
                        @foreach($teams as $team)
                            <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-30">
                                <div class="ab-team-card">
                                    <div class="ab-team-thumb">
                                        <img class="img-fluid" src="{{ asset_image('assets/images/team/'.$team->photo) }}" alt="{{ $team->name }}" loading="lazy">
                                        <ul class="ab-team-social">
                                            @if($team->facebook)<li><a href="{{ $team->facebook }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a></li>@endif
                                            @if($team->twitter)<li><a href="{{ $team->twitter }}" target="_blank" rel="noopener" aria-label="Twitter"><i class="fab fa-x-twitter"></i></a></li>@endif
                                            @if($team->linkedin)<li><a href="{{ $team->linkedin }}" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a></li>@endif
                                        </ul>
                                    </div>
                                    <div class="ab-team-content">
                                        <h3>{{ $team->name }}</h3>
                                        <p>{{ $team->designation }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <div class="prt-row padding_zero-section bg-base-skin overflow-hidden clearfix">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12 p-0">
                        <div class="marquee-block overflow-hidden">
                            <div class="marquee">
                                <div class="marquee-content">
                                    @for ($r = 0; $r < 5; $r++)
                                        @foreach (['Web Design', 'Software Development', 'E-commerce', 'Digital Marketing', 'SEO', 'IT Support'] as $text)
                                            <div class="marquee-text">{{ $text }}</div>
                                        @endforeach
                                    @endfor
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if($pricings->count())
            <section class="prt-row ab-pricing-section bg-base-grey clearfix">
                <div class="container">
                    <div class="row wow fadeInUp">
                        <div class="col-lg-12">
                            <div class="section-title-block text-center pb-20">
                                <div class="subtitle-wrapper"><div class="subtitle"><h2>Packages</h2></div></div>
                                <div class="section-title"><h3 class="title">Our most popular <span>packages</span></h3></div>
                            </div>
                        </div>
                    </div>
                    <div class="row justify-content-center wow fadeInUp">
                        @foreach($pricings as $pricing)
                            <div class="col-lg-4 col-md-6 mb-30">
                                <div class="ab-price-card {{ $pricing->is_featured ? 'featured' : '' }}">
                                    @if($pricing->is_featured)
                                        <span class="ab-price-ribbon">Most popular</span>
                                    @endif
                                    <h3>{{ $pricing->title }}</h3>
                                    <div class="ab-price">{{ $pricing->currency ?: '৳' }}{{ $pricing->price }}</div>
                                    <small>{{ $pricing->duration }}</small>
                                    <ul class="ab-price-list">
                                        @foreach(explode(',', $pricing->features) as $feature)
                                            <li><i class="flaticon-check-box"></i>{{ trim($feature) }}</li>
                                        @endforeach
                                    </ul>
                                    <a href="{{ $pricing->order_link }}" target="_blank" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill {{ $pricing->is_featured ? 'prt-btn-color-skincolor' : 'prt-btn-color-darkcolor' }}">Order now</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        @if($testimonials->count())
            <section class="prt-row testimonial-section clearfix">
                <div class="container wow fadeInUp">
                    <div class="row align-items-end">
                        <div class="col-lg-7">
                            <div class="testimonial-section-title">
                                <div class="section-title-block">
                                    <div class="subtitle-wrapper"><div class="subtitle"><h2>Testimonials</h2></div></div>
                                    <div class="section-title"><h3 class="title">What our clients <span>say about us</span></h3></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-5">
                            <div class="prt-section-desc pb-10"><p class="text-base-dark">Real feedback from business owners who trusted us with their websites, software and marketing.</p></div>
                        </div>
                    </div>
                    <div class="row pt-35 res-991-pt-0">
                        <div class="col-lg-12">
                            <div class="row slick_slider"
                                data-slick='{"slidesToShow": 3, "slidesToScroll": 1, "arrows":true, "autoplay":false, "infinite":true, "responsive": [{"breakpoint":1199,"settings":{"slidesToShow": 2}}, {"breakpoint":767,"settings":{"slidesToShow": 1}}]}'>
                                @foreach($testimonials as $testimonial)
                                    <div class="testimonials">
                                        <div class="testimonials-inner-item">
                                            <div class="testimonial-content">
                                                <div class="ab-stars">
                                                    @for($s = 1; $s <= 5; $s++)
                                                        <i class="fa{{ $s <= (int) ($testimonial->rating ?? 5) ? 's' : 'r' }} fa-star"></i>
                                                    @endfor
                                                </div>
                                                <blockquote>{{ $testimonial->message }}</blockquote>
                                                <div class="testimonial-avatar">
                                                    <div class="testimonial-img pr-15"><img width="150" height="150" class="img-fluid" src="{{ asset_image('assets/images/testimonials/'.$testimonial->photo) }}" alt="{{ $testimonial->name }}"></div>
                                                    <div class="testimonial-caption">
                                                        <h3>{{ $testimonial->name }}</h3>
                                                        <label>{{ $testimonial->designation }}</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif

        @if($brands->count())
            <section class="prt-row ab-brand-section bg-base-grey clearfix">
                <div class="container">
                    <div class="row wow fadeInUp">
                        <div class="col-lg-12">
                            <div class="section-title-block text-center pb-20">
                                <div class="subtitle-wrapper"><div class="subtitle"><h2>Our clients</h2></div></div>
                                <div class="section-title"><h3 class="title">Brands that <span>trust us</span></h3></div>
                            </div>
                        </div>
                    </div>
                    <div class="row justify-content-center wow fadeInUp">
                        @foreach($brands as $brand)
                            <div class="col-lg-3 col-md-4 col-6 mb-20">
                                <div class="client-box-main">
                                    <div class="client-box">
                                        <div class="client-thumbnail">
                                            <a href="{{ $brand->url ?: '#' }}" target="_blank" rel="noopener" title="{{ $brand->name }}">
                                                <img class="img-fluid" src="{{ asset_image('assets/images/brands/'.$brand->photo) }}" alt="{{ $brand->name }}" loading="lazy">
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
    </div>

    @push('styles')
    <style>
        .ab-page .ab-media { position: relative; display: inline-block; }
        .ab-page .ab-media img { width: 100%; object-fit: cover; }
        .ab-page .ab-exp { position: absolute; left: -15px; bottom: 40px; padding: 18px 24px; border-radius: 20px; background: var(--base-skin); color: var(--base-white); text-align: left; box-shadow: 0 18px 40px rgba(0, 84, 223, .3); }
        .ab-page .ab-exp strong { display: block; font-family: var(--base-headingfont); font-size: 42px; line-height: 1; font-weight: 700; }
        .ab-page .ab-exp span { font-weight: 500; }
        .ab-page .ab-btns { display: flex; flex-wrap: wrap; gap: 15px; }
        .ab-page .ab-btns .prt-btn { margin: 0; }

        .ab-page .ab-counter-section { padding: 80px 0; }
        .ab-page .ab-counter { text-align: center; color: var(--base-white); }
        .ab-page .ab-counter-icon { width: 76px; height: 76px; margin: 0 auto 18px; border-radius: 50%; display: flex; align-items: center; justify-content: center; background: rgba(255, 255, 255, .08); border: 1px solid rgba(255, 255, 255, .15); transition: background .3s; }
        .ab-page .ab-counter:hover .ab-counter-icon { background: var(--base-skin); }
        .ab-page .ab-counter-icon i { font-size: 34px; line-height: 1; color: var(--base-white); }
        .ab-page .ab-counter strong { display: block; font-family: var(--base-headingfont); font-size: 48px; line-height: 1.1; font-weight: 700; color: var(--base-white); }
        .ab-page .ab-counter span { display: block; margin-top: 6px; color: rgba(255, 255, 255, .75); font-size: 16px; }

        .ab-page .ab-team-card { height: 100%; transition: transform .4s ease; }
        .ab-page .ab-team-card:hover { transform: translateY(-8px); }
        .ab-page .ab-team-thumb { position: relative; overflow: hidden; border-radius: 30px; aspect-ratio: 4 / 5; background: var(--base-grey); }
        .ab-page .ab-team-thumb img { width: 100%; height: 100%; object-fit: cover; object-position: top center; transition: transform .6s ease; }
        .ab-page .ab-team-card:hover .ab-team-thumb img { transform: scale(1.05); }
        .ab-page .ab-team-social { position: absolute; right: 15px; top: 15px; margin: 0; padding: 0; list-style: none; display: flex; flex-direction: column; gap: 8px; }
        .ab-page .ab-team-social li a { width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; background: var(--base-white); color: var(--base-dark); font-size: 14px; transform: translateX(60px); opacity: 0; transition: all .35s ease; }
        .ab-page .ab-team-social li:nth-child(2) a { transition-delay: .05s; }
        .ab-page .ab-team-social li:nth-child(3) a { transition-delay: .1s; }
        .ab-page .ab-team-card:hover .ab-team-social li a { transform: none; opacity: 1; }
        .ab-page .ab-team-social li a:hover { background: var(--base-skin); color: var(--base-white); }
        .ab-page .ab-team-content { position: relative; margin: -45px 20px 0; padding: 18px 20px; border-radius: 15px; background: var(--base-white); border: 1px solid rgba(0, 25, 76, .15); text-align: center; }
        .ab-page .ab-team-content h3 { font-size: 20px; line-height: 28px; margin-bottom: 2px; color: var(--base-dark); }
        .ab-page .ab-team-content p { margin: 0; font-size: 15px; color: var(--base-skin); }

        .ab-page .ab-price-card { position: relative; height: 100%; padding: 40px 35px; border-radius: 30px; background: var(--base-white); border: 1px solid rgba(0, 25, 76, .1); display: flex; flex-direction: column; transition: transform .4s, box-shadow .4s; }
        .ab-page .ab-price-card:hover { transform: translateY(-8px); box-shadow: 0 25px 50px rgba(0, 23, 70, .1); }
        .ab-page .ab-price-card.featured { background: var(--base-dark); border-color: var(--base-dark); }
        .ab-page .ab-price-card h3 { font-size: 24px; margin-bottom: 15px; color: var(--base-dark); }
        .ab-page .ab-price-card.featured :is(h3, .ab-price) { color: var(--base-white); }
        .ab-page .ab-price { font-family: var(--base-headingfont); font-size: 48px; font-weight: 700; line-height: 1; color: var(--base-dark); }
        .ab-page .ab-price-card small { display: block; margin-top: 8px; color: #566e7c; }
        .ab-page .ab-price-card.featured small { color: rgba(255, 255, 255, .7); }
        .ab-page .ab-price-ribbon { position: absolute; top: 25px; right: 25px; padding: 5px 14px; border-radius: 30px; background: var(--base-skin); color: var(--base-white); font-size: 13px; font-weight: 600; }
        .ab-page .ab-price-list { list-style: none; margin: 28px 0 32px; padding: 26px 0 0; border-top: 1px solid rgba(0, 25, 76, .1); flex: 1; }
        .ab-page .ab-price-card.featured .ab-price-list { border-color: rgba(255, 255, 255, .15); }
        .ab-page .ab-price-list li { display: flex; align-items: flex-start; gap: 10px; padding: 6px 0; color: #566e7c; }
        .ab-page .ab-price-card.featured .ab-price-list li { color: rgba(255, 255, 255, .85); }
        .ab-page .ab-price-list li i { color: var(--base-skin); font-size: 18px; line-height: 1.4; }
        .ab-page .ab-price-card .prt-btn { align-self: flex-start; }

        .ab-page .ab-stars { margin-bottom: 15px; color: #ffb400; font-size: 14px; display: flex; gap: 3px; }
        .ab-page .testimonials { padding: 0 15px; }
        .ab-page .client-thumbnail { min-height: 110px; display: flex; align-items: center; justify-content: center; }
        .ab-page .client-thumbnail img { max-height: 70px; width: auto; object-fit: contain; }

        @media (max-width: 991px) {
            .ab-page .ab-counter-section { padding: 60px 0; }
            .ab-page .ab-media { margin-left: 15px; }
        }
        @media (max-width: 767px) {
            .ab-page .ab-exp { left: 10px; bottom: 20px; padding: 12px 18px; }
            .ab-page .ab-exp strong { font-size: 32px; }
            .ab-page .ab-counter strong { font-size: 36px; }
            .ab-page .ab-price-card { padding: 32px 26px; }
            .ab-page .ab-price { font-size: 40px; }
        }
    </style>
    @endpush
