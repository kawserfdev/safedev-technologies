<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;

class RouteGuideController extends Controller
{
    public function index()
    {
        $descriptions = $this->knownDescriptions();
        $allRoutes = [];
        $counts = [
            'all' => 0,
            'frontend' => 0,
            'user' => 0,
            'payment' => 0,
            'admin' => 0,
            'api' => 0,
        ];

        foreach (Route::getRoutes() as $route) {
            $uri = '/' . ltrim($route->uri(), '/');
            if ($uri === '//') {
                $uri = '/';
            }

            $methods = array_values(array_diff($route->methods(), ['HEAD', 'OPTIONS']));
            if ($methods === []) {
                $methods = ['GET'];
            }

            $name = $route->getName() ?: '';
            $action = $route->getActionName();
            if ($action === 'Closure') {
                $shortAction = 'View / Closure';
            } elseif (str_contains($action, '@')) {
                $shortAction = class_basename(explode('@', $action)[0]) . '@' . explode('@', $action)[1];
            } else {
                $shortAction = class_basename($action);
            }

            $group = $this->classifyRoute($uri);
            $counts['all']++;
            $counts[$group] = ($counts[$group] ?? 0) + 1;

            $desc = $descriptions[$uri]
                ?? $descriptions[$name]
                ?? $this->describeFromAction($uri, $name, $shortAction, $methods);

            $canOpen = in_array('GET', $methods, true)
                && !str_contains($uri, '{')
                && !str_starts_with($uri, '/api/')
                && !str_contains($uri, 'delete')
                && !str_contains($uri, 'logout')
                && !str_contains($uri, 'datatables')
                && !str_contains($uri, 'backup')
                && !str_contains($uri, 'cache');

            $allRoutes[] = [
                'methods' => $methods,
                'uri' => $uri,
                'name' => $name,
                'action' => $shortAction,
                'group' => $group,
                'description' => $desc,
                'can_open' => $canOpen,
            ];
        }

        usort($allRoutes, fn ($a, $b) => strcmp($a['uri'], $b['uri']));

        return view('admin.route-guide.index', [
            'homepageSections' => $this->homepageSetupGuide(),
            'pageUseCases' => $this->pageSetupUseCases(),
            'allRoutes' => $allRoutes,
            'counts' => $counts,
        ]);
    }

    private function classifyRoute(string $uri): string
    {
        if (str_starts_with($uri, '/api/') || $uri === '/sanctum/csrf-cookie') {
            return 'api';
        }
        if (str_starts_with($uri, '/admin')) {
            return 'admin';
        }
        if (str_starts_with($uri, '/user/')) {
            return 'user';
        }
        if (
            str_starts_with($uri, '/pay/')
            || str_starts_with($uri, '/subscription/')
            || str_starts_with($uri, '/digital-product/')
            || str_starts_with($uri, '/course/payment/')
            || str_starts_with($uri, '/digital-download/')
            || str_starts_with($uri, '/invoice/')
        ) {
            return 'payment';
        }

        return 'frontend';
    }

    private function homepageSetupGuide(): array
    {
        return [
            [
                'key' => 'general',
                'title' => 'সাধারণ সেটিংস (General & Header/Footer Brand)',
                'edit_route' => 'admin.inqord-home.edit',
                'edit_param' => 'general',
                'paths' => ['/'],
                'desc' => 'সাইটের টাইটেল, লোগো, ফুটার লোগো, Favicon, ব্র্যান্ড রং (#fec418 / #1e1e1e) এবং টপবার ইমেইল-ফোন-সোশ্যাল লিংক সেট করুন।',
                'where' => 'হোমপেজ + সকল ফ্রন্টএন্ড পেজের হেডার ও ফুটারে স্বয়ংক্রিয়ভাবে লোড হয়।',
            ],
            [
                'key' => 'menu',
                'title' => 'মেনু ও মেগা-মেনু লিংক (Header Navigation)',
                'edit_route' => 'admin.inqord-home.edit',
                'edit_param' => 'menu',
                'paths' => ['/', '/about', '/service', '/portfolio', '/products', '/courses', '/team', '/priceing', '/contact', '/freeconsultant', '/blog'],
                'desc' => 'হেডার মেনু ও মেগা-মেনুর আইটেমে "লেখা | /path" ফরম্যাটে এই পাবলিক পেজের পাথগুলো দিন। মেগা-মেনুর CTA বাটনে সাধারণত /contact বা /freeconsultant ব্যবহার করুন।',
                'where' => 'সব পাবলিক পেজের উপরের নেভিগেশন বার।',
            ],
            [
                'key' => 'hero',
                'title' => 'হিরো স্লাইডার (Hero CTA Buttons)',
                'edit_route' => 'admin.inqord-home.edit',
                'edit_param' => 'hero',
                'paths' => ['/freeconsultant', '/portfolio', '/priceing', '/products', '/service', '/contact'],
                'desc' => 'হিরো ব্যানারের Primary ও Outline বাটনে কনসালটেশন (/freeconsultant), প্রজেক্ট (/portfolio), প্রাইসিং (/priceing) বা প্রোডাক্ট স্টোর (/products) পাথ দিন।',
                'where' => 'হোমপেজের একদম উপরের ব্যানার সেকশন।',
            ],
            [
                'key' => 'about',
                'title' => 'আমাদের সম্পর্কে (About & Call Block)',
                'edit_route' => 'admin.inqord-home.edit',
                'edit_param' => 'about',
                'paths' => ['/about', '/about-us', '/contact'],
                'desc' => 'হোমপেজের About সেকশনের তথ্য, ফিচার পয়েন্ট ও কল নম্বর সেট করুন। বিস্তারিত পেজের জন্য /about লিংক ব্যবহার করুন।',
                'where' => 'হোমপেজ About সেকশন + /about ও /team পেজ।',
            ],
            [
                'key' => 'services',
                'title' => 'সার্ভিস সেকশন (Services Cards)',
                'edit_route' => 'admin.inqord-home.edit',
                'edit_param' => 'services',
                'paths' => ['/service', '/contact', '/freeconsultant'],
                'desc' => 'হোমপেজের ৬টি সার্ভিস কার্ড ও নিচের লিংক ("You can also find our Services...") এ /service বা /contact পাথ ব্যবহার করুন।',
                'where' => 'হোমপেজ Services সেকশন; সম্পূর্ণ সার্ভিস তালিকা /service পেজে দেখায়।',
            ],
            [
                'key' => 'clients',
                'title' => 'ক্লায়েন্ট ও ব্র্যান্ড লোগো (Estimate CTA)',
                'edit_route' => 'admin.inqord-home.edit',
                'edit_param' => 'clients',
                'paths' => ['/contact', '/freeconsultant'],
                'desc' => 'হোমপেজের "Request an estimate" বাটনের লিংকে /contact বা /freeconsultant দিন এবং পার্টনার ব্র্যান্ড লোগো আপলোড করুন।',
                'where' => 'হোমপেজ Clients & Brands ব্যানার।',
            ],
            [
                'key' => 'process',
                'title' => 'কাজের ধাপ ও মার্কি (Working Process)',
                'edit_route' => 'admin.inqord-home.edit',
                'edit_param' => 'process',
                'paths' => ['/contact', '/about', '/service'],
                'desc' => '"Explore more" বাটনে /contact বা /about দিন এবং ৩টি প্রসেস স্টেপ ও নিচের মার্কি টেক্সট এডিট করুন।',
                'where' => 'হোমপেজের Process ও Marquee স্ট্রিপ।',
            ],
            [
                'key' => 'projects',
                'title' => 'প্রজেক্ট ও পোর্টফোলিও (Projects Showcase)',
                'edit_route' => 'admin.inqord-home.edit',
                'edit_param' => 'projects',
                'paths' => ['/portfolio', '/products'],
                'desc' => 'হোমপেজের প্রজেক্ট কার্ডগুলোতে ডেমো বা /portfolio পাথ দিন। পূর্ণ পোর্টফোলিও /admin/portfolio থেকে পরিচালিত হয়।',
                'where' => 'হোমপেজের ডার্ক Portfolio সেকশন।',
            ],
            [
                'key' => 'blog',
                'title' => 'ব্লগ ও আর্টিকেল (Blog Section)',
                'edit_route' => 'admin.inqord-home.edit',
                'edit_param' => 'blog',
                'paths' => ['/blog', '/blog/{slug}'],
                'desc' => 'হোমপেজের ব্লগ কার্ডগুলোর লিংকে /blog অথবা নির্দিষ্ট পোস্টের /blog/{slug} ব্যবহার করুন।',
                'where' => 'হোমপেজ Blog সেকশন; পোস্টগুলো /admin/blog থেকে যোগ করা যায়।',
            ],
            [
                'key' => 'footer',
                'title' => 'ফুটার, নিউজলেটার ও লিগ্যাল লিংক',
                'edit_route' => 'admin.inqord-home.edit',
                'edit_param' => 'footer',
                'paths' => ['/subscribers', '/privacy-policy', '/terms-of-service', '/data-deletion', '/about', '/contact', '/portfolio', '/priceing', '/blog'],
                'desc' => 'নিউজলেটার ফর্ম স্বয়ংক্রিয়ভাবে POST /subscribers এ সাবমিট হয়। কলাম লিংকে /service, /about, /contact, /portfolio, /priceing এবং লিগ্যাল লিংকে /terms-of-service ও /privacy-policy দিন।',
                'where' => 'সব পাবলিক পেজের ফুটার।',
            ],
            [
                'key' => 'quote',
                'title' => 'কোট পপআপ ফর্ম (Get a Quote)',
                'edit_route' => 'admin.inqord-home.edit',
                'edit_param' => 'quote',
                'paths' => ['/free-consultant/store'],
                'desc' => 'হেডার বা মেনু থেকে ওপেন হওয়া Quote পপআপ ফর্মটি POST /free-consultant/store এন্ডপয়েন্টে সাবমিট হয় এবং /admin/consultancy তে সেভ হয়।',
                'where' => 'সব ফ্রন্টএন্ড পেজের পপআপ মডাল।',
            ],
        ];
    }

    private function pageSetupUseCases(): array
    {
        return [
            [
                'category' => 'পাবলিক পেজ ও ডিজাইন সেটআপ',
                'items' => [
                    ['path' => '/', 'method' => 'GET', 'name' => 'frontend.index', 'desc' => 'মূল হোমপেজ — সব কনটেন্ট Admin → হোমপেজ ডিজাইন থেকে নিয়ন্ত্রিত হয়।', 'admin_route' => 'admin.inqord-home.edit'],
                    ['path' => '/about', 'method' => 'GET', 'name' => 'Closure', 'desc' => 'প্রধান About পেজ — About সেকশন, টিম ও প্রাইসিং দেখায়।', 'admin_route' => 'admin.about.edit'],
                    ['path' => '/about-us', 'method' => 'GET', 'name' => 'about.us', 'desc' => 'বিকল্প স্ট্যাটিক About Us পেজ (PageController)।', 'admin_route' => null],
                    ['path' => '/service', 'method' => 'GET', 'name' => 'Closure', 'desc' => 'সার্ভিস পেজ — Admin → Service ও About সেকশন থেকে ডেটা নেয়।', 'admin_route' => 'admin.service.index'],
                    ['path' => '/portfolio', 'method' => 'GET', 'name' => 'Closure', 'desc' => 'ক্যাটাগরি ফিল্টারসহ পোর্টফোলিও প্রজেক্ট তালিকা।', 'admin_route' => 'admin.portfolio.index'],
                    ['path' => '/products', 'method' => 'GET', 'name' => 'frontend.products', 'desc' => 'ডিজিটাল প্রোডাক্ট স্টোর ক্যাটালগ পেজ।', 'admin_route' => 'admin.products.index'],
                    ['path' => '/product/{slug}', 'method' => 'GET', 'name' => 'frontend.product.details', 'desc' => 'একটি নির্দিষ্ট প্রোডাক্টের বিস্তারিত ও বাই বাটন পেজ।', 'admin_route' => 'admin.products.index'],
                    ['path' => '/product/{product}/buy', 'method' => 'GET/POST', 'name' => 'digital-product.checkout', 'desc' => 'প্রোডাক্ট কেনার চেকআউট ও পেমেন্ট শুরু করার এন্ডপয়েন্ট।', 'admin_route' => 'admin.products.index'],
                    ['path' => '/courses', 'method' => 'GET', 'name' => 'frontend.courses.index', 'desc' => 'সকল কোর্সের তালিকা পেজ।', 'admin_route' => 'admin.courses.index'],
                    ['path' => '/courses/{course}', 'method' => 'GET', 'name' => 'frontend.courses.show', 'desc' => 'নির্দিষ্ট কোর্সের বিস্তারিত ও এনরোল পেজ।', 'admin_route' => 'admin.courses.index'],
                    ['path' => '/team', 'method' => 'GET', 'name' => 'frontend.team', 'desc' => 'টিম মেম্বার তালিকা পেজ।', 'admin_route' => 'admin.team.index'],
                    ['path' => '/priceing', 'method' => 'GET', 'name' => 'frontend.pricing', 'desc' => 'প্যাকেজ ও প্রাইসিং প্ল্যান পেজ (লক্ষ্য করুন: বানান /priceing)।', 'admin_route' => 'admin.pricing.index'],
                    ['path' => '/contact', 'method' => 'GET', 'name' => 'Closure', 'desc' => 'যোগাযোগ ফর্ম ও অফিস ঠিকানা পেজ (POST /contact-submit এ পাঠায়)।', 'admin_route' => 'admin.contact.index'],
                    ['path' => '/freeconsultant', 'method' => 'GET', 'name' => 'Closure', 'desc' => 'ফ্রি কনসালটেশন বুকিং পেজ (POST /free-consultant/store এ পাঠায়)।', 'admin_route' => 'admin.consultancy.index'],
                    ['path' => '/blog', 'method' => 'GET', 'name' => 'front.blog.index', 'desc' => 'সকল ব্লগ পোস্টের তালিকা।', 'admin_route' => 'admin.blog.index'],
                    ['path' => '/blog/{slug}', 'method' => 'GET', 'name' => 'front.blog.show', 'desc' => 'একক ব্লগ পোস্ট পড়ার পেজ।', 'admin_route' => 'admin.blog.index'],
                    ['path' => '/privacy-policy', 'method' => 'GET', 'name' => 'privacy.policy', 'desc' => 'প্রাইভেসি পলিসি পেজ (ফুটার লিংকে ব্যবহার করুন)।', 'admin_route' => null],
                    ['path' => '/terms-of-service', 'method' => 'GET', 'name' => 'terms.service', 'desc' => 'টার্মস অব সার্ভিস পেজ (ফুটার লিংকে ব্যবহার করুন)।', 'admin_route' => null],
                    ['path' => '/data-deletion', 'method' => 'GET', 'name' => 'data.deletion', 'desc' => 'ডাটা ডিলিশন নির্দেশিকা পেজ।', 'admin_route' => null],
                ],
            ],
            [
                'category' => 'ফর্ম সাবমিশন, লাইভ চ্যাট ও পেমেন্ট এন্ডপয়েন্ট',
                'items' => [
                    ['path' => '/contact-submit', 'method' => 'POST', 'name' => 'frontend.contact.store', 'desc' => 'Contact পেজের ফর্ম সাবমিশন রিসিভ করে।', 'admin_route' => 'admin.contact.index'],
                    ['path' => '/free-consultant/store', 'method' => 'POST', 'name' => 'frontend.consultancy.store', 'desc' => 'Consultancy পেজ ও হোমপেজের Quote পপআপ ফর্ম রিসিভ করে।', 'admin_route' => 'admin.consultancy.index'],
                    ['path' => '/subscribers', 'method' => 'POST', 'name' => 'front.subscribers.store', 'desc' => 'ফুটারের নিউজলেটার সাবস্ক্রিপশন ইমেইল সেভ করে।', 'admin_route' => 'admin.subscriber.index'],
                    ['path' => '/live-chat/bootstrap', 'method' => 'GET', 'name' => 'frontend.live-chat.bootstrap', 'desc' => 'ভিজিটর লাইভ চ্যাট উইজেট লোড ও পূর্ববর্তী মেসেজ আনে।', 'admin_route' => 'admin.live-chat.index'],
                    ['path' => '/live-chat/send', 'method' => 'POST', 'name' => 'frontend.live-chat.send', 'desc' => 'ভিজিটর চ্যাট মেসেজ পাঠানোর এন্ডপয়েন্ট।', 'admin_route' => 'admin.live-chat.index'],
                    ['path' => '/live-chat/poll', 'method' => 'GET', 'name' => 'frontend.live-chat.poll', 'desc' => 'অ্যাডমিনের নতুন রিপ্লাই পোল করে।', 'admin_route' => 'admin.live-chat.index'],
                    ['path' => '/pay/{invoice}', 'method' => 'GET/POST', 'name' => 'payment.checkout.show', 'desc' => 'নিজস্ব পেমেন্ট চেকআউট পেজ ও গেটওয়ে প্রসেসিং।', 'admin_route' => 'admin.payments.index'],
                    ['path' => '/subscription/pay/{license}', 'method' => 'GET', 'name' => 'subscription.pay', 'desc' => 'প্রোডাক্ট সাবস্ক্রিপশন রিনিউ পেমেন্ট শুরু করে।', 'admin_route' => 'admin.payments.index'],
                    ['path' => '/invoice/live/{order_number}', 'method' => 'GET', 'name' => 'frontend.invoice.live', 'desc' => 'কাস্টমারের জন্য পাবলিক লাইভ ইনভয়েস ও PDF প্রিন্ট পেজ।', 'admin_route' => 'admin.pos.invoices'],
                    ['path' => '/digital-download/{token}', 'method' => 'GET', 'name' => 'digital-product.download.page', 'desc' => 'টোকেন ভিত্তিক ডিজিটাল প্রোডাক্ট ডাউনলোড পেজ।', 'admin_route' => 'admin.products.index'],
                ],
            ],
            [
                'category' => 'ক্লায়েন্ট অথেনটিকেশন ও ইউজার ড্যাশবোর্ড',
                'items' => [
                    ['path' => '/login', 'method' => 'GET/POST', 'name' => 'login', 'desc' => 'ক্লায়েন্ট সাইন-ইন ও রেজিস্ট্রেশন পেজ (হেডার Sign In বাটনে ব্যবহৃত)।', 'admin_route' => null],
                    ['path' => '/register', 'method' => 'POST', 'name' => 'front.register', 'desc' => 'নতুন ক্লায়েন্ট অ্যাকাউন্ট তৈরি করে।', 'admin_route' => 'admin.staff.index'],
                    ['path' => '/user-reset/request', 'method' => 'GET', 'name' => 'user.forgot.password', 'desc' => 'OTP-ভিত্তিক পাসওয়ার্ড রিসেট রিকোয়েস্ট পেজ।', 'admin_route' => null],
                    ['path' => '/user/dashboard', 'method' => 'GET', 'name' => 'user.dashboard', 'desc' => 'লগইন করা ক্লায়েন্টের মূল ড্যাশবোর্ড।', 'admin_route' => null],
                    ['path' => '/user/services', 'method' => 'GET', 'name' => 'user.services.index', 'desc' => 'ক্লায়েন্টের কেনা সার্ভিস ও লাইসেন্স তালিকা।', 'admin_route' => null],
                    ['path' => '/user/digital-downloads', 'method' => 'GET', 'name' => 'user.digital-downloads.index', 'desc' => 'ক্লায়েন্টের কেনা ডিজিটাল প্রোডাক্ট ফাইল ও টিউটোরিয়াল।', 'admin_route' => null],
                    ['path' => '/user/courses', 'method' => 'GET', 'name' => 'user.courses.index', 'desc' => 'ক্লায়েন্টের এনরোল করা কোর্স প্লেয়ার।', 'admin_route' => null],
                    ['path' => '/user/support-tickets', 'method' => 'GET/POST', 'name' => 'user.support', 'desc' => 'ক্লায়েন্ট সাপোর্ট টিকেট তৈরি ও চ্যাট।', 'admin_route' => 'admin.tickets.index'],
                    ['path' => '/user/profile', 'method' => 'GET', 'name' => 'user.profile', 'desc' => 'ক্লায়েন্ট প্রোফাইল আপডেট।', 'admin_route' => null],
                ],
            ],
            [
                'category' => 'পাবলিক API ও লাইসেন্স / অ্যাপ এন্ডপয়েন্ট',
                'items' => [
                    ['path' => '/api/verify-license', 'method' => 'POST', 'name' => 'api.verify.license', 'desc' => 'ক্লায়েন্ট স্ক্রিপ্টের লাইসেন্স কী ও ডোমেইন যাচাই করে (throttle: 60/min)।', 'admin_route' => null],
                    ['path' => '/api/fetch-license', 'method' => 'GET', 'name' => 'api.fetch.license', 'desc' => 'ক্লায়েন্ট ইনস্টলেশনে স্বয়ংক্রিয়ভাবে লাইসেন্স কী ফেচ করে।', 'admin_route' => null],
                    ['path' => '/api/license-notice', 'method' => 'GET', 'name' => 'license.notice.status', 'desc' => 'রিমোট সাইটের সাবস্ক্রিপশন বকেয়া নোটিশ স্ট্যাটাস রিটার্ন করে।', 'admin_route' => null],
                    ['path' => '/license-notice.js', 'method' => 'GET', 'name' => 'license.notice.script', 'desc' => 'রিমোট ক্লায়েন্ট সাইটে এম্বেডযোগ্য নোটিশ JS স্ক্রিপ্ট।', 'admin_route' => null],
                    ['path' => '/api/support/v1/tickets', 'method' => 'GET/POST', 'name' => '—', 'desc' => 'এক্সটার্নাল সাপোর্ট টিকেট API (status, list, create, reply, close)।', 'admin_route' => 'admin.tickets.index'],
                    ['path' => '/api/creativepay/sms/ingest', 'method' => 'POST', 'name' => '—', 'desc' => 'মোবাইল SMS অ্যাপ থেকে পেমেন্ট SMS ইনজেস্ট করে।', 'admin_route' => 'admin.payments.sms-logs'],
                    ['path' => '/api/creativepay/app/login', 'method' => 'POST', 'name' => '—', 'desc' => 'অ্যাডমিন/পেমেন্ট মোবাইল অ্যাপের অথেনটিকেশন ও ম্যানেজমেন্ট API।', 'admin_route' => 'admin.payments.app-qr'],
                ],
            ],
        ];
    }

    private function knownDescriptions(): array
    {
        return [
            '/' => 'হোমপেজ (Admin → হোমপেজ ডিজাইন থেকে নিয়ন্ত্রিত)',
            '/about' => 'পাবলিক About Us পেজ (সার্ভিস, টিম ও প্রাইসিং সহ)',
            '/about-us' => 'স্ট্যাটিক About Us পেজ',
            '/service' => 'পাবলিক Services পেজ',
            '/portfolio' => 'পাবলিক পোর্টফোলিও প্রজেক্ট তালিকা',
            '/products' => 'ডিজিটাল প্রোডাক্ট স্টোর পেজ',
            '/product/{slug}' => 'নির্দিষ্ট ডিজিটাল প্রোডাক্ট বিস্তারিত পেজ',
            '/product/{product}/buy' => 'ডিজিটাল প্রোডাক্ট চেকআউট পেজ',
            '/courses' => 'পাবলিক কোর্স ক্যাটালগ পেজ',
            '/courses/{course}' => 'কোর্সের বিস্তারিত ও এনরোলমেন্ট পেজ',
            '/team' => 'টিম মেম্বার পেজ',
            '/priceing' => 'প্রাইসিং প্ল্যান পেজ',
            '/contact' => 'যোগাযোগ পেজ ও মেসেজ ফর্ম',
            '/contact-us' => 'বিকল্প স্ট্যাটিক Contact Us পেজ',
            '/freeconsultant' => 'ফ্রি কনসালটেশন বুকিং পেজ',
            '/blog' => 'পাবলিক ব্লগ তালিকা পেজ',
            '/blog/{slug}' => 'ব্লগ আর্টিকেল বিস্তারিত পেজ',
            '/privacy-policy' => 'প্রাইভেসি পলিসি পেজ',
            '/terms-of-service' => 'টার্মস অব সার্ভিস পেজ',
            '/data-deletion' => 'ডাটা ডিলিশন পলিসি পেজ',
            '/login' => 'ক্লায়েন্ট লগইন ও রেজিস্ট্রেশন পেজ',
            '/logout' => 'ক্লায়েন্ট লগআউট',
            '/register' => 'ক্লায়েন্ট রেজিস্ট্রেশন সাবমিট',
            '/subscribers' => 'ফুটার নিউজলেটার সাবস্ক্রিপশন সাবমিট',
            '/contact-submit' => 'কনট্যাক্ট ফর্ম সাবমিট',
            '/free-consultant/store' => 'ফ্রি কনসালটেশন ও Quote পপআপ ফর্ম সাবমিট',
            '/live-chat/bootstrap' => 'লাইভ চ্যাট উইজেট ইনিশিয়ালাইজেশন',
            '/live-chat/send' => 'ভিজিটর লাইভ চ্যাট মেসেজ প্রেরণ',
            '/live-chat/poll' => 'লাইভ চ্যাট নতুন রিপ্লাই চেক',
            '/invoice/live/{order_number}' => 'পাবলিক লাইভ ইনভয়েস ভিউ ও PDF প্রিন্ট',
            '/pay/{invoice}' => 'অনলাইন পেমেন্ট চেকআউট পেজ',
            '/api/verify-license' => 'লাইসেন্স কী ভেরিফিকেশন API',
            '/api/fetch-license' => 'লাইসেন্স অটো-সিঙ্ক API',
            '/api/license-notice' => 'লাইসেন্স বকেয়া/স্ট্যাটাস নোটিশ API',
            '/license-notice.js' => 'রিমোট সাইটের লাইসেন্স নোটিশ স্ক্রিপ্ট',
            '/admin/inqord-home/{section?}' => 'হোমপেজ ডিজাইন এডিটর (সেকশন ভিত্তিক)',
            '/admin/about-section/edit' => 'About ও Service পেজের হিরো/সেকশন এডিটর',
            '/admin/frontend-theme' => 'অন্যান্য ফ্রন্টএন্ড পেজের থিম কালার সেটিংস',
            '/admin/route-guide' => 'এই রাউট, পেজ ও এন্ডপয়েন্ট গাইড পেজ',
            '/admin/dashboard' => 'অ্যাডমিন মূল ড্যাশবোর্ড',
            '/admin/login' => 'অ্যাডমিন লগইন পেজ',
            '/user/dashboard' => 'ক্লায়েন্ট ড্যাশবোর্ড',
        ];
    }

    private function describeFromAction(string $uri, string $name, string $shortAction, array $methods): string
    {
        $methodLabel = implode('/', $methods);
        $resourceLabels = [
            'inqord-home' => 'হোমপেজ ডিজাইন সেকশন',
            'frontend-theme' => 'ফ্রন্টএন্ড থিম রঙ',
            'generalsettings' => 'জেনারেল ওয়েবসাইট সেটিংস',
            'nameservers' => 'ডিফল্ট নেমসার্ভার সেটিংস',
            'portfolio-category' => 'পোর্টফোলিও ক্যাটাগরি',
            'portfolio' => 'পোর্টফোলিও প্রজেক্ট',
            'products' => 'ডিজিটাল প্রোডাক্ট',
            'product-orders' => 'প্রোডাক্ট অর্ডার',
            'service' => 'সার্ভিস আইটেম',
            'pricing' => 'প্রাইসিং প্ল্যান',
            'counter' => 'কাউন্টার স্ট্যাটস',
            'team' => 'টিম মেম্বার',
            'blog' => 'ব্লগ পোস্ট',
            'courses' => 'কোর্স ও লেসন',
            'tickets' => 'সাপোর্ট টিকেট',
            'live-chat' => 'ভিজিটর লাইভ চ্যাট',
            'consultancy' => 'ফ্রি কনসালটেশন অনুরোধ',
            'contact' => 'কনট্যাক্ট মেসেজ',
            'payments' => 'পেমেন্ট ও লেনদেন',
            'pos' => 'POS সেল ও ইনভয়েস',
            'customer' => 'কাস্টমার ম্যানেজমেন্ট',
            'expense' => 'দৈনিক খরচ',
            'report' => 'ফান্ড ও রিপোর্ট',
            'subscriber' => 'নিউজলেটার সাবস্ক্রাইবার',
            'media' => 'মিডিয়া লাইব্রেরি',
            'staff' => 'ইউজার / স্টাফ ম্যানেজমেন্ট',
            'role' => 'রোল ও পারমিশন',
            'administator' => 'অ্যাডমিনিস্ট্রেটর অ্যাকাউন্ট',
            'language' => 'ফ্রন্টএন্ড ভাষা সেটিংস',
            'admin-language' => 'অ্যাডমিন ভাষা সেটিংস',
            'seo' => 'SEO ও অ্যানালিটিক্স',
            'social' => 'সোশ্যাল লিংক / লগইন সেটিংস',
            'email' => 'ইমেইল কনফিগারেশন',
            'cron' => 'ক্রন জব টাস্ক',
            'creativepay' => 'মোবাইল অ্যাপ / পেমেন্ট API',
            'support/v1' => 'রিমোট সাপোর্ট টিকেট API',
            'digital-downloads' => 'ক্লায়েন্ট ডিজিটাল ডাউনলোড',
            'license' => 'লাইসেন্স ও রিনিউয়াল',
            'user-reset' => 'ইউজার পাসওয়ার্ড রিসেট',
        ];

        foreach ($resourceLabels as $needle => $label) {
            if (str_contains($uri, $needle)) {
                return "{$label} ({$methodLabel} → {$shortAction})";
            }
        }

        return $name !== ''
            ? "{$name} ({$methodLabel} → {$shortAction})"
            : "{$methodLabel} → {$shortAction}";
    }
}
