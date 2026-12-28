
{{-- --- অর্থ ব্যবস্থাপনা এবং পস সেকশন শুরু --- --}}
<li>
    <a href="#finance-section" class="accordion-toggle wave-effect" data-toggle="collapse" aria-expanded="false">
        <i class="fas fa-wallet"></i>{{ __('Finance & POS') }}
    </a>
    <ul class="collapse list-unstyled" id="finance-section" data-parent="#accordion">
        <li>
            {{-- পস সেল পেজ (GET রাউট ব্যবহার করা হয়েছে) --}}
            <a href="{{ route('admin.pos.index') }}"><span><i class="fas fa-shopping-cart"></i> {{ __('POS - New Sale') }}</span></a>
        </li>
        <li>
            {{-- কাস্টমার লিস্ট --}}
            <a href="{{ route('admin.customer.index') }}"><span><i class="fas fa-user-friends"></i> {{ __('Customers') }}</span></a>
        </li>
        <li>
            {{-- দৈনিক খরচ এন্ট্রি --}}
            <a href="{{ route('admin.expense.index') }}"><span><i class="fas fa-money-bill-wave"></i> {{ __('Daily Expenses') }}</span></a>
        </li>
        <li>
            {{-- তহবিল এবং আয়-ব্যয় রিপোর্ট --}}
            <a href="{{ route('admin.report.fund') }}"><span><i class="fas fa-chart-line"></i> {{ __('Fund Statement') }}</span></a>
        </li>
    </ul>
</li>
{{-- --- অর্থ ব্যবস্থাপনা এবং পস সেকশন শেষ --- --}}

<li>
    <a href="{{ route('admin.media.index') }}" class="wave-effect">
        <i class="fas fa-photo-video"></i>{{ __('Media Library') }}
    </a>
</li>

<li>
    <a href="#product-section" class="accordion-toggle wave-effect" data-toggle="collapse" aria-expanded="false">
        <i class="fas fa-shopping-cart"></i>{{ __('Product Management') }}
    </a>
    <ul class="collapse list-unstyled" id="product-section" data-parent="#accordion">
        <li>
            {{-- সকল প্রোডাক্টের তালিকা দেখার লিঙ্ক --}}
            <a href="{{ route('admin.products.index') }}"><span><i class="fas fa-th-large"></i> {{ __('All Products') }}</span></a>
        </li>
        <li>
            {{-- নতুন প্রোডাক্ট যোগ করার লিঙ্ক --}}
            <a href="{{ route('admin.products.create') }}"><span><i class="fas fa-plus-circle"></i> {{ __('Add New Product') }}</span></a>
        </li>
        <li>
            {{-- প্রোডাক্ট অর্ডার তালিকা --}}
            <a href="{{ route('admin.product-orders.index') }}"><span><i class="fas fa-receipt"></i> {{ __('Product Orders') }}</span></a>
        </li>
    </ul>
</li>

<li>
    <a href="#service-section" class="accordion-toggle wave-effect" data-toggle="collapse" aria-expanded="false">
        <i class="fas fa-tools"></i>{{ __('Our Services') }}
    </a>
    <ul class="collapse list-unstyled" id="service-section" data-parent="#accordion">
        <li>
            <a href="{{ route('admin.service.index') }}"><span><i class="fas fa-list"></i> {{ __('All Services') }}</span></a>
        </li>
        <li>
            <a href="{{ route('admin.service.create') }}"><span><i class="fas fa-plus-circle"></i> {{ __('Add New Service') }}</span></a>
        </li>
    </ul>
</li>

<li>
    <a href="#course-section" class="accordion-toggle wave-effect" data-toggle="collapse" aria-expanded="false">
        <i class="fas fa-graduation-cap"></i>{{ __('Courses') }}
    </a>
    <ul class="collapse list-unstyled" id="course-section" data-parent="#accordion">
        <li>
            <a href="{{ route('admin.courses.index') }}"><span><i class="fas fa-list"></i> {{ __('All Courses') }}</span></a>
        </li>
        <li>
            <a href="{{ route('admin.courses.create') }}"><span><i class="fas fa-plus-circle"></i> {{ __('Add Course') }}</span></a>
        </li>
    </ul>
</li>

<li>
    <a href="#portfolio-section" class="accordion-toggle wave-effect" data-toggle="collapse" aria-expanded="false">
        <i class="fas fa-briefcase"></i>{{ __('Portfolio') }}
    </a>
    <ul class="collapse list-unstyled" id="portfolio-section" data-parent="#accordion">
        <li>
            <a href="{{ route('admin.portfolio-category.index') }}"><span><i class="fas fa-folder"></i> {{ __('Categories') }}</span></a>
        </li>
        <li>
            <a href="{{ route('admin.portfolio.index') }}"><span><i class="fas fa-briefcase"></i> {{ __('All Projects') }}</span></a>
        </li>
        <li>
            <a href="{{ route('admin.portfolio.create') }}"><span><i class="fas fa-plus-circle"></i> {{ __('Add New Project') }}</span></a>
        </li>
    </ul>
</li>

<li>
    <a href="#blog-section" class="accordion-toggle wave-effect" data-toggle="collapse" aria-expanded="false">
        <i class="fas fa-newspaper"></i>{{ __('Blog') }}
    </a>
    <ul class="collapse list-unstyled" id="blog-section" data-parent="#accordion">
        <li>
            <a href="{{ route('admin.blog.index') }}"><span><i class="fas fa-list"></i> {{ __('All Posts') }}</span></a>
        </li>
        <li>
            <a href="{{ route('admin.blog.create') }}"><span><i class="fas fa-plus-circle"></i> {{ __('Add New Post') }}</span></a>
        </li>
    </ul>
</li>








<li>
    <a href="#menu-team" class="accordion-toggle wave-effect" data-toggle="collapse" aria-expanded="false">
        <i class="fas fa-users"></i>{{ __('Team Management') }}
    </a>
    <ul class="collapse list-unstyled" id="menu-team" data-parent="#accordion">
        <li>
            <a href="{{ route('admin.team.index') }}"><span><i class="fas fa-users"></i> {{ __('All Members') }}</span></a>
        </li>
        <li>
            <a href="{{ route('admin.team.create') }}"><span><i class="fas fa-user-plus"></i> {{ __('Add New Member') }}</span></a>
        </li>
    </ul>
</li>

{{-- --- সাপোর্ট টিকেট সেকশন শুরু --- --}}
<li>
    <a href="{{ route('admin.tickets.index') }}" class="wave-effect">
        <i class="fas fa-headset"></i> 
        <span>{{ __('Support Tickets') }}</span>
        
        @php
            // পেন্ডিং টিকেটের সংখ্যা গণনার জন্য (আপনার ডাটাবেস অনুযায়ী)
            $pending_tickets_count = \Illuminate\Support\Facades\DB::table('tickets')->where('status', 'pending')->count();
        @endphp
        
        @if($pending_tickets_count > 0)
            <span class="badge badge-danger ml-2">{{ $pending_tickets_count }}</span>
        @endif
    </a>
</li>
{{-- --- সাপোর্ট টিকেট সেকশন শেষ --- --}}

{{-- Website Live Chat --}}
<li>
    <a href="{{ route('admin.live-chat.index') }}" class="wave-effect">
        <i class="fas fa-comments"></i>
        <span>{{ __('Live Chat') }}</span>
        @php
            try {
                $lcUnread = \App\Models\LiveChatConversation::sum('admin_unread');
            } catch (\Throwable $e) {
                $lcUnread = 0;
            }
        @endphp
        @if($lcUnread > 0)
            <span class="badge badge-danger ml-2">{{ $lcUnread }}</span>
        @endif
    </a>
</li>

<li>
    <a href="{{ route('admin.consultancy.index') }}" class="wave-effect">
        <i class="fas fa-headset"></i> <span>{{ __('Free Consultancy') }}</span>
    </a>
</li>

<li>
    <a href="{{ route('admin.contact.index') }}" class="wave-effect">
        <i class="fas fa-envelope"></i> <span>{{ __('Contact Messages') }}</span>
    </a>
</li>

<li>
    <a href="{{ route('admin.payments.index') }}" class="wave-effect">
        <i class="fas fa-money-check-alt"></i>
        <span>{{ __('Payments') }}</span>
        @php
            $pending_payments = \App\Models\PaymentTransaction::platform()->where('status', 'pending')->count();
        @endphp
        @if($pending_payments > 0)
            <span class="badge badge-warning ml-2">{{ $pending_payments }}</span>
        @endif
    </a>
</li>

{{-- --- Cron Jobs / Scheduled Tasks Menu --- --}}
<li>
    <a href="{{ route('admin.cron.index') }}" class="wave-effect">
        <i class="fas fa-clock"></i>
        <span>{{ __('Cron Jobs') }}</span>
    </a>
</li>

{{-- --- User/Staff Management Menu Start --- --}}
<li>
    <a href="#menu-users" class="accordion-toggle wave-effect" data-toggle="collapse" aria-expanded="false">
        <i class="fas fa-users"></i>{{ __('User Management') }}
    </a>
    <ul class="collapse list-unstyled" id="menu-users" data-parent="#accordion">
        
        {{-- ১. নতুন ইউজার তৈরি --}}
        <li>
            <a href="{{ route('admin.staff.create') }}">
                <span><i class="fas fa-user-plus"></i> {{ __('Add New User') }}</span>
            </a>
        </li>

        {{-- ২. সকল ইউজার লিস্ট --}}
        <li>
            <a href="{{ route('admin.staff.index') }}">
                <span><i class="fas fa-list-ul"></i> {{ __('All Users List') }}</span>
            </a>
        </li>

    </ul>
</li>
{{-- --- User/Staff Management Menu End --- --}}






<li>
    <a href="#inqord-home-menu" class="accordion-toggle wave-effect" data-toggle="collapse" aria-expanded="false">
        <i class="fas fa-home"></i>হোমপেজ ডিজাইন
    </a>
    <ul class="collapse list-unstyled" id="inqord-home-menu" data-parent="#accordion">
        @foreach (app(\App\Services\InqordHomeContent::class)->schema() as $iqKey => $iqSection)
        <li>
            <a href="{{ route('admin.inqord-home.edit', $iqKey) }}"><span><i class="fas fa-angle-double-right"></i> {{ $iqSection['title'] }}</span></a>
        </li>
        @endforeach
    </ul>
</li>

<li>
    <a href="#frontend-customization" class="accordion-toggle wave-effect" data-toggle="collapse" aria-expanded="false">
        <i class="fas fa-desktop"></i>অন্যান্য পেজ সেটআপ
    </a>
    <ul class="collapse list-unstyled" id="frontend-customization" data-parent="#accordion">
        <li>
            <a href="{{ route('admin.about.edit') }}"><span><i class="fas fa-address-card"></i> About ও Service পেজ</span></a>
        </li>
        <li>
            <a href="{{ route('admin.counter.index') }}"><span><i class="fas fa-sort-numeric-up"></i> {{ __('Counter Section') }}</span></a>
        </li>
        <li>
            <a href="{{ route('admin.pricing.index') }}"><span><i class="fas fa-tags"></i> {{ __('All Pricing Plans') }}</span></a>
        </li>
        <li>
            <a href="{{ route('social.link.index') }}"><span><i class="fas fa-share-alt"></i> {{ __('Social Settings') }}</span></a>
        </li>
        <li>
            <a href="{{ route('admin.frontend-theme.edit') }}"><span><i class="fas fa-palette"></i> অন্যান্য পেজের রং</span></a>
        </li>
        <li>
            <a href="{{ route('admin.route-guide.index') }}"><span><i class="fas fa-route"></i> রাউট ও পেজ গাইড</span></a>
        </li>
    </ul>
</li>





  
<li>
    <a href="#general" class="accordion-toggle wave-effect" data-toggle="collapse" aria-expanded="false">
        <i class="fas fa-cogs"></i>{{__('General Settings')}}
    </a>
	

	
    <ul class="collapse list-unstyled" id="general" data-parent="#accordion">
	
	
		        <li>
            <a href="{{route('admin.generalsettings.websiteContent')}}"><span><i class="fas fa-angle-double-right"></i>{{__('Website settings')}}</span></a>
        </li>
        <li>
            <a href="{{ route('admin.nameservers.edit') }}"><span><i class="fas fa-angle-double-right"></i>{{__('Nameservers') }}</span></a>
        </li>
        <li>
            <a href="{{route('admin.generalsettings.logo')}}"><span><i class="fas fa-angle-double-right"></i>{{__('Logo')}}</span></a>
        </li>
        <li>
            <a href="{{route('admin.generalsettings.favicon')}}"><span><i class="fas fa-angle-double-right"></i>{{__('Favicon')}}</span></a>
        </li>





    </ul>
</li>




   


  
<li>
    <a href="#emails" class="accordion-toggle wave-effect" data-toggle="collapse" aria-expanded="false">
        <i class="fas fa-at"></i>{{__('Email Settings')}}
    </a>
    <ul class="collapse list-unstyled" id="emails" data-parent="#accordion">
        <li><a href="{{route('admin.email.config')}}"><span><i class="fas fa-angle-double-right"></i>{{__('Email Configurations')}}</span></a></li>  
    </ul>
</li>


<li>
    <a href="#seoTools" class="accordion-toggle wave-effect" data-toggle="collapse" aria-expanded="false">
        <i class="fas fa-wrench"></i>{{__('SEO Tools')}}
    </a>
    <ul class="collapse list-unstyled" id="seoTools" data-parent="#accordion">
        <li>
            <a href="{{ route('seo.meta.keywords') }}"><span><i class="fas fa-angle-double-right"></i>{{__('Website Meta Keywords')}}</span></a>
        </li>
    </ul>
</li>







<li>
    <a href="{{ route('admin.cache.clear') }}" class=" wave-effect"><i class="fa fa-database"></i>{{ __('Clear Cache') }}</a>
</li>    



