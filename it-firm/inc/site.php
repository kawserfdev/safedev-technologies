<?php

define('SITE_ROOT', dirname(__DIR__));
define('DATA_FILE', SITE_ROOT . '/data/content.json');
define('MESSAGES_FILE', SITE_ROOT . '/data/messages.json');
define('CONFIG_FILE', SITE_ROOT . '/data/config.php');
define('UPLOAD_DIR', SITE_ROOT . '/uploads');

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/** "Leading with [technology] delivering" -> highlighted <span>, newlines -> <br>. */
function hl($value): string
{
    $html = e($value);
    $html = preg_replace('/\[(.+?)\]/u', '<span>$1</span>', $html);
    return nl2br($html, false);
}

/** Highlight-free single-line text, for alt/title attributes. */
function plain($value): string
{
    return e(trim(preg_replace('/\s+/', ' ', str_replace(['[', ']'], '', strip_tags((string) $value)))));
}

function lines($value): array
{
    return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $value)), 'strlen'));
}

/** "Label | link" lines -> [['label' => .., 'url' => ..]] */
function links($value): array
{
    $out = [];
    foreach (lines($value) as $line) {
        [$label, $url] = array_pad(array_map('trim', explode('|', $line, 2)), 2, '#');
        $out[] = ['label' => $label, 'url' => $url !== '' ? $url : '#'];
    }
    return $out;
}

function url_attr($value): string
{
    $value = trim((string) $value);
    if ($value === '' || preg_match('/^\s*(javascript|data|vbscript):/i', $value)) {
        return '#';
    }
    return e($value);
}

function color($value, string $fallback): string
{
    return preg_match('/^#[0-9a-fA-F]{3,8}$/', (string) $value) ? $value : $fallback;
}

/* ------------------------------------------------------------------ */
/* Schema: drives both the admin forms and default content.            */
/* ------------------------------------------------------------------ */

function schema(): array
{
    $icons = 'flaticon-personal-information, flaticon-user-groups, flaticon-expertise, flaticon-settings, flaticon-clock, flaticon-award, flaticon-check-box, flaticon-24-7, flaticon-cloud-computing, flaticon-it-service, flaticon-laptop, flaticon-smartphone, flaticon-pen-tool, flaticon-analysis, flaticon-optimization, flaticon-medal, flaticon-call-center, flaticon-computer-setting, flaticon-data-model, flaticon-targeting';

    return [
        'general' => [
            'title' => 'সাধারণ সেটিংস',
            'fields' => [
                'site_title' => ['label' => 'সাইটের টাইটেল (ব্রাউজার ট্যাব)', 'type' => 'text', 'default' => 'Nexora Labs — Software, IT & Web Design Studio'],
                'meta_description' => ['label' => 'Meta description (SEO)', 'type' => 'textarea', 'default' => 'Nexora Labs builds websites, e-commerce, custom software and mobile apps for growing businesses in Bangladesh and abroad.'],
                'logo' => ['label' => 'লোগো (হেডার)', 'type' => 'image', 'default' => 'images/logo_demo1.svg'],
                'footer_logo' => ['label' => 'লোগো (ফুটার)', 'type' => 'image', 'default' => 'images/logo_demo1.svg'],
                'favicon' => ['label' => 'Favicon', 'type' => 'image', 'default' => 'images/favicon.png'],
                'color_skin' => ['label' => 'প্রধান রং (বাটন, হাইলাইট)', 'type' => 'color', 'default' => '#0054df'],
                'color_dark' => ['label' => 'গাঢ় রং (হেডার, হেডিং, ফুটার)', 'type' => 'color', 'default' => '#001746'],
                'color_grey' => ['label' => 'হালকা ব্যাকগ্রাউন্ড রং', 'type' => 'color', 'default' => '#eff3fa'],
                'email' => ['label' => 'ইমেইল', 'type' => 'text', 'default' => 'hello@nexoralabs.com'],
                'phone' => ['label' => 'ফোন নম্বর', 'type' => 'text', 'default' => '+880 1700-000000'],
                'whatsapp' => ['label' => 'WhatsApp নম্বর (শুধু সংখ্যা, যেমন 8801700000000)', 'type' => 'text', 'default' => '8801700000000'],
                'address_short' => ['label' => 'টপবারের ঠিকানা', 'type' => 'text', 'default' => 'Mohammadpur, Dhaka 1207'],
                'facebook' => ['label' => 'Facebook লিংক', 'type' => 'text', 'default' => '#'],
                'instagram' => ['label' => 'Instagram লিংক', 'type' => 'text', 'default' => '#'],
                'twitter' => ['label' => 'Twitter/X লিংক', 'type' => 'text', 'default' => '#'],
                'linkedin' => ['label' => 'LinkedIn লিংক', 'type' => 'text', 'default' => '#'],
                'quote_button' => ['label' => 'হেডারের বাটনের লেখা', 'type' => 'text', 'default' => 'Get a Quote'],
                'show_topbar' => ['label' => 'টপবার দেখাবে', 'type' => 'toggle', 'default' => '1'],
                'show_whatsapp' => ['label' => 'ভাসমান WhatsApp বাটন দেখাবে', 'type' => 'toggle', 'default' => '1'],
            ],
        ],
        'menu' => [
            'title' => 'মেনু',
            'fields' => [
                'items' => ['label' => 'মেনু আইটেম', 'type' => 'repeater', 'fields' => [
                    'label' => ['label' => 'লেখা', 'type' => 'text'],
                    'url' => ['label' => 'লিংক (যেমন #app-services)', 'type' => 'text'],
                ], 'default' => [
                    ['label' => 'Home', 'url' => '#app-home'],
                    ['label' => 'About', 'url' => '#app-about'],
                    ['label' => 'Services', 'url' => '#app-services'],
                    ['label' => 'Projects', 'url' => '#app-work'],
                    ['label' => 'Blog', 'url' => '#app-blog'],
                    ['label' => 'Contact', 'url' => '#contact-us'],
                ]],
            ],
        ],
        'hero' => [
            'title' => 'হিরো স্লাইডার',
            'fields' => [
                'enabled' => ['label' => 'সেকশন দেখাবে', 'type' => 'toggle', 'default' => '1'],
                'slides' => ['label' => 'স্লাইড', 'type' => 'repeater', 'fields' => [
                    'image' => ['label' => 'ব্যানার ছবি (১৯২০×৭০০ এর মতো)', 'type' => 'image'],
                    'subtitle' => ['label' => 'ছোট লেখা (ঐচ্ছিক)', 'type' => 'text'],
                    'title' => ['label' => 'বড় টাইটেল (ঐচ্ছিক, [শব্দ] = হাইলাইট)', 'type' => 'textarea'],
                    'button_text' => ['label' => 'বাটনের লেখা', 'type' => 'text'],
                    'button_link' => ['label' => 'বাটনের লিংক', 'type' => 'text'],
                ], 'default' => [
                    ['image' => 'images/slider/slider_2.png', 'subtitle' => 'Software & web studio — Dhaka', 'title' => "We build websites and\nsoftware that [grow] your business", 'button_text' => 'Get a free quote', 'button_link' => '#contact-us'],
                    ['image' => 'images/slider/slider_1.jpg', 'subtitle' => 'Custom software & ERP', 'title' => "Smart systems that run\nyour business [24/7]", 'button_text' => 'Our services', 'button_link' => '#app-services'],
                    ['image' => 'images/slider/slider_3.png', 'subtitle' => 'Mobile apps', 'title' => "Android & iOS apps\nyour customers [love]", 'button_text' => 'See projects', 'button_link' => '#app-work'],
                ]],
            ],
        ],
        'about' => [
            'title' => 'অ্যাবাউট',
            'fields' => [
                'enabled' => ['label' => 'সেকশন দেখাবে', 'type' => 'toggle', 'default' => '1'],
                'features' => ['label' => 'উপরের ৩টা ফিচার বক্স', 'type' => 'repeater', 'hint' => 'আইকন: ' . $icons, 'fields' => [
                    'icon' => ['label' => 'আইকন ক্লাস', 'type' => 'text'],
                    'title' => ['label' => 'টাইটেল', 'type' => 'text'],
                    'text' => ['label' => 'লেখা', 'type' => 'textarea'],
                ], 'default' => [
                    ['icon' => 'flaticon-personal-information', 'title' => 'Trusted services', 'text' => '320+ projects delivered for businesses across Bangladesh and abroad.'],
                    ['icon' => 'flaticon-user-groups', 'title' => 'Dedicated team', 'text' => 'Designers, developers and project managers — all in-house.'],
                    ['icon' => 'flaticon-expertise', 'title' => '9+ Years experience', 'text' => 'Building reliable websites and software since 2017.'],
                ]],
                'image' => ['label' => 'বড় ছবি', 'type' => 'image', 'default' => 'images/founder.jpg'],
                'subtitle' => ['label' => 'সাবটাইটেল', 'type' => 'text', 'default' => 'About us'],
                'title' => ['label' => 'টাইটেল ([শব্দ] = হাইলাইট)', 'type' => 'textarea', 'default' => 'Leading with [technology] delivering with trust.'],
                'text' => ['label' => 'বিবরণ', 'type' => 'textarea', 'default' => 'Nexora Labs is a software and web design studio in Dhaka. We design, build and look after websites, online stores, business software and mobile apps — and we stay with our clients long after launch.'],
                'points' => ['label' => 'চেক পয়েন্ট', 'type' => 'repeater', 'fields' => [
                    'title' => ['label' => 'টাইটেল', 'type' => 'text'],
                    'text' => ['label' => 'লেখা', 'type' => 'text'],
                ], 'default' => [
                    ['title' => 'Dedicated 24/7 support', 'text' => 'Real people, not ticket bots'],
                    ['title' => 'Agile & fast working', 'text' => 'Weekly demos, no surprises'],
                ]],
                'call_title' => ['label' => 'কল বক্সের টাইটেল', 'type' => 'text', 'default' => 'Call to ask any question:'],
                'call_phone' => ['label' => 'কল বক্সের নম্বর', 'type' => 'text', 'default' => '+880 1700-000000'],
                'call_note' => ['label' => 'কল বক্সের নোট', 'type' => 'text', 'default' => 'Sat–Thu, 10am – 8pm'],
            ],
        ],
        'services' => [
            'title' => 'সার্ভিস',
            'fields' => [
                'enabled' => ['label' => 'সেকশন দেখাবে', 'type' => 'toggle', 'default' => '1'],
                'subtitle' => ['label' => 'সাবটাইটেল', 'type' => 'text', 'default' => 'What we offer'],
                'title' => ['label' => 'টাইটেল', 'type' => 'textarea', 'default' => "High-impact design and\n[development] services"],
                'items' => ['label' => 'সার্ভিস', 'type' => 'repeater', 'fields' => [
                    'image' => ['label' => 'আইকন/ছবি', 'type' => 'image'],
                    'title' => ['label' => 'টাইটেল', 'type' => 'text'],
                    'text' => ['label' => 'বিবরণ', 'type' => 'textarea'],
                    'link' => ['label' => 'লিংক', 'type' => 'text'],
                ], 'default' => [
                    ['image' => 'images/service/service1.svg', 'title' => 'Website development', 'text' => 'Business websites and landing pages that load fast, rank on Google and are easy to update from an admin panel.', 'link' => '#contact-us'],
                    ['image' => 'images/service/service2.svg', 'title' => 'E-commerce stores', 'text' => 'Online shops with bKash/card payments, courier integration, Pixel & GTM tracking and order management.', 'link' => '#contact-us'],
                    ['image' => 'images/service/service3.svg', 'title' => 'Custom software & ERP', 'text' => 'POS, inventory, HR, school and hospital management systems built around how your team already works.', 'link' => '#contact-us'],
                    ['image' => 'images/service/service4.svg', 'title' => 'Mobile app development', 'text' => 'Android and iOS apps from a single codebase, with backend and admin dashboard included.', 'link' => '#contact-us'],
                    ['image' => 'images/service/service5.svg', 'title' => 'UI/UX & branding', 'text' => 'Logos, brand guides and product design tested with real users before a line of code is written.', 'link' => '#contact-us'],
                    ['image' => 'images/service/service6.svg', 'title' => 'Hosting & digital marketing', 'text' => 'Managed hosting, backups, security, SEO and Facebook/Google ads that turn traffic into sales.', 'link' => '#contact-us'],
                ]],
                'bottom_text' => ['label' => 'নিচের লেখা', 'type' => 'text', 'default' => 'Not sure what you need? Talk to us for a'],
                'bottom_link_text' => ['label' => 'নিচের লিংকের লেখা', 'type' => 'text', 'default' => 'free consultation'],
                'bottom_link' => ['label' => 'নিচের লিংক', 'type' => 'text', 'default' => '#contact-us'],
            ],
        ],
        'clients' => [
            'title' => 'ক্লায়েন্ট',
            'fields' => [
                'enabled' => ['label' => 'সেকশন দেখাবে', 'type' => 'toggle', 'default' => '1'],
                'review_title' => ['label' => 'রিভিউ বক্সের লেখা', 'type' => 'text', 'default' => '250+ Happy clients'],
                'title' => ['label' => 'টাইটেল', 'type' => 'text', 'default' => 'Highly acclaimed company'],
                'text' => ['label' => 'বিবরণ', 'type' => 'textarea', 'default' => 'From local shops to growing enterprises, businesses trust us to build and run the technology behind their growth.'],
                'button_text' => ['label' => 'বাটনের লেখা', 'type' => 'text', 'default' => 'Request an estimate'],
                'button_link' => ['label' => 'বাটনের লিংক', 'type' => 'text', 'default' => '#contact-us'],
                'brands_title' => ['label' => 'লোগোর উপরের লেখা', 'type' => 'text', 'default' => 'Trusted by leading brands'],
                'logos' => ['label' => 'ক্লায়েন্ট লোগো', 'type' => 'repeater', 'fields' => [
                    'image' => ['label' => 'লোগো', 'type' => 'image'],
                    'link' => ['label' => 'লিংক (ঐচ্ছিক)', 'type' => 'text'],
                ], 'default' => [
                    ['image' => 'images/client/client-logo8.png', 'link' => '#'],
                    ['image' => 'images/client/client-logo7.png', 'link' => '#'],
                    ['image' => 'images/client/client-logo5.png', 'link' => '#'],
                    ['image' => 'images/client/client-8.png', 'link' => '#'],
                    ['image' => 'images/client/client-logo3.png', 'link' => '#'],
                    ['image' => 'images/client/client-logo2.png', 'link' => '#'],
                    ['image' => 'images/client/client-logo1.png', 'link' => '#'],
                    ['image' => 'images/client/client-logo8.png', 'link' => '#'],
                ]],
            ],
        ],
        'process' => [
            'title' => 'কাজের ধাপ',
            'fields' => [
                'enabled' => ['label' => 'সেকশন দেখাবে', 'type' => 'toggle', 'default' => '1'],
                'subtitle' => ['label' => 'সাবটাইটেল', 'type' => 'text', 'default' => 'Working process'],
                'title' => ['label' => 'টাইটেল', 'type' => 'textarea', 'default' => "Explore our best\nproven work [procedure]"],
                'text' => ['label' => 'বিবরণ', 'type' => 'textarea', 'default' => 'A clear, simple process with a fixed price, weekly progress links and a dedicated project manager from day one.'],
                'button_text' => ['label' => 'বাটনের লেখা', 'type' => 'text', 'default' => 'Start a project'],
                'button_link' => ['label' => 'বাটনের লিংক', 'type' => 'text', 'default' => '#contact-us'],
                'steps' => ['label' => 'ধাপ', 'type' => 'repeater', 'fields' => [
                    'image' => ['label' => 'ছবি', 'type' => 'image'],
                    'title' => ['label' => 'টাইটেল', 'type' => 'text'],
                    'text' => ['label' => 'লেখা', 'type' => 'textarea'],
                ], 'default' => [
                    ['image' => 'images/single-img-6.jpg', 'title' => 'Discovery & planning', 'text' => 'We understand your goals and send a clear written proposal.'],
                    ['image' => 'images/single-img-7.jpg', 'title' => 'Design & development', 'text' => 'Designs first, then weekly builds you can click through.'],
                    ['image' => 'images/single-img-8.jpg', 'title' => 'Launch & support', 'text' => 'Go live, train your team and keep everything running.'],
                ]],
                'marquee' => ['label' => 'চলমান লেখার লাইন (প্রতি লাইনে একটা)', 'type' => 'textarea', 'default' => "Ready to collaborate?\nTalk to our team today\nConnect with confidence"],
            ],
        ],
        'projects' => [
            'title' => 'প্রজেক্ট',
            'fields' => [
                'enabled' => ['label' => 'সেকশন দেখাবে', 'type' => 'toggle', 'default' => '1'],
                'subtitle' => ['label' => 'সাবটাইটেল', 'type' => 'text', 'default' => 'Our projects'],
                'title' => ['label' => 'টাইটেল', 'type' => 'textarea', 'default' => "Featured [projects] we’re\nproud to share"],
                'items' => ['label' => 'প্রজেক্ট', 'type' => 'repeater', 'fields' => [
                    'image' => ['label' => 'ছবি', 'type' => 'image'],
                    'category' => ['label' => 'ক্যাটাগরি', 'type' => 'text'],
                    'title' => ['label' => 'নাম', 'type' => 'text'],
                    'link' => ['label' => 'লিংক', 'type' => 'text'],
                ], 'default' => [
                    ['image' => 'images/work-shop.jpg', 'category' => 'E-commerce', 'title' => 'ShopBD online store', 'link' => '#contact-us'],
                    ['image' => 'images/work-erp.jpg', 'category' => 'Software, ERP', 'title' => 'EduSmart school ERP', 'link' => '#contact-us'],
                    ['image' => 'images/work-app.jpg', 'category' => 'Mobile app', 'title' => 'RideNow delivery app', 'link' => '#contact-us'],
                    ['image' => 'images/work-restaurant.jpg', 'category' => 'Branding, Website', 'title' => 'Aroma restaurant', 'link' => '#contact-us'],
                    ['image' => 'images/portfolio/portfolio-04.png', 'category' => 'Cloud, Development', 'title' => 'MediCare hospital system', 'link' => '#contact-us'],
                    ['image' => 'images/portfolio/portfolio-07.png', 'category' => 'Design, Development', 'title' => 'Green Agro portal', 'link' => '#contact-us'],
                ]],
            ],
        ],
        'testimonials' => [
            'title' => 'টেস্টিমোনিয়াল',
            'fields' => [
                'enabled' => ['label' => 'সেকশন দেখাবে', 'type' => 'toggle', 'default' => '1'],
                'subtitle' => ['label' => 'সাবটাইটেল', 'type' => 'text', 'default' => 'Testimonial'],
                'title' => ['label' => 'টাইটেল', 'type' => 'textarea', 'default' => "See what our\n[customers] are saying"],
                'text' => ['label' => 'বিবরণ', 'type' => 'textarea', 'default' => 'We measure success by how our clients’ businesses grow. Here is what a few of them have to say.'],
                'score' => ['label' => 'রেটিং লেখা', 'type' => 'text', 'default' => 'Trust score 4.9'],
                'items' => ['label' => 'মতামত', 'type' => 'repeater', 'fields' => [
                    'quote' => ['label' => 'মতামত', 'type' => 'textarea'],
                    'name' => ['label' => 'নাম', 'type' => 'text'],
                    'role' => ['label' => 'পদবি', 'type' => 'text'],
                    'photo' => ['label' => 'ছবি', 'type' => 'image'],
                ], 'default' => [
                    ['quote' => 'Our online sales more than doubled in three months. They trained our staff and still answer my calls on a Friday.', 'name' => 'Rafiq Ahmed', 'role' => 'Owner, ShopBD', 'photo' => 'images/team-2.jpg'],
                    ['quote' => 'Fee collection used to take three days every month. Now it is done before lunch. Our teachers love the software.', 'name' => 'Sumaiya Mahmud', 'role' => 'Principal, EduSmart', 'photo' => 'images/team-3.jpg'],
                    ['quote' => 'Honest about what was possible, honest about the price — and they delivered our app two weeks early.', 'name' => 'Sadia Islam', 'role' => 'Founder, RideNow', 'photo' => 'images/team-1.jpg'],
                ]],
            ],
        ],
        'cta' => [
            'title' => 'CTA সেকশন',
            'fields' => [
                'enabled' => ['label' => 'সেকশন দেখাবে', 'type' => 'toggle', 'default' => '1'],
                'title' => ['label' => 'বড় টাইটেল', 'type' => 'textarea', 'default' => "Navigating success, your trusted\npartner in [IT services*]"],
                'features' => ['label' => 'ফিচার', 'type' => 'repeater', 'hint' => 'আইকন: ' . $icons, 'fields' => [
                    'icon' => ['label' => 'আইকন ক্লাস', 'type' => 'text'],
                    'title' => ['label' => 'লেখা', 'type' => 'text'],
                ], 'default' => [
                    ['icon' => 'flaticon-settings', 'title' => 'Built from the ground up'],
                    ['icon' => 'flaticon-clock', 'title' => 'Around-the-clock support'],
                    ['icon' => 'flaticon-personal-information', 'title' => 'Improved performance'],
                ]],
                'button1_text' => ['label' => 'বাটন ১ লেখা', 'type' => 'text', 'default' => 'View all services'],
                'button1_link' => ['label' => 'বাটন ১ লিংক', 'type' => 'text', 'default' => '#app-services'],
                'button2_text' => ['label' => 'বাটন ২ লেখা', 'type' => 'text', 'default' => 'Request an estimate'],
                'button2_link' => ['label' => 'বাটন ২ লিংক', 'type' => 'text', 'default' => '#contact-us'],
            ],
        ],
        'blog' => [
            'title' => 'ব্লগ / নিউজ',
            'fields' => [
                'enabled' => ['label' => 'সেকশন দেখাবে', 'type' => 'toggle', 'default' => '1'],
                'subtitle' => ['label' => 'সাবটাইটেল', 'type' => 'text', 'default' => 'Latest news'],
                'title' => ['label' => 'টাইটেল', 'type' => 'textarea', 'default' => "Stay up to date with\nour newest blog [articles]"],
                'items' => ['label' => 'পোস্ট', 'type' => 'repeater', 'fields' => [
                    'image' => ['label' => 'ছবি', 'type' => 'image'],
                    'title' => ['label' => 'টাইটেল', 'type' => 'text'],
                    'categories' => ['label' => 'ক্যাটাগরি (কমা দিয়ে)', 'type' => 'text'],
                    'author' => ['label' => 'লেখক', 'type' => 'text'],
                    'author_photo' => ['label' => 'লেখকের ছবি', 'type' => 'image'],
                    'time' => ['label' => 'সময় (যেমন 2 weeks ago)', 'type' => 'text'],
                    'link' => ['label' => 'লিংক', 'type' => 'text'],
                ], 'default' => [
                    ['image' => 'images/blog/blog01.jpg', 'title' => 'How much does an e-commerce website cost in Bangladesh?', 'categories' => 'E-commerce, Guide', 'author' => 'Arif Hossain', 'author_photo' => 'images/founder.jpg', 'time' => '2 weeks ago', 'link' => '#'],
                    ['image' => 'images/blog/blog06.jpg', 'title' => 'Facebook Pixel & CAPI: tracking every sale correctly', 'categories' => 'Marketing, Tracking', 'author' => 'Nusrat Jahan', 'author_photo' => 'images/team-3.jpg', 'time' => '1 month ago', 'link' => '#'],
                    ['image' => 'images/blog/blog03.jpg', 'title' => 'Why your school needs management software in 2026', 'categories' => 'Software, Education', 'author' => 'Tanvir Rahman', 'author_photo' => 'images/team-2.jpg', 'time' => '2 months ago', 'link' => '#'],
                    ['image' => 'images/blog/blog04.jpg', 'title' => 'Flutter vs native: choosing the right mobile app stack', 'categories' => 'Mobile, Development', 'author' => 'Sadia Islam', 'author_photo' => 'images/team-1.jpg', 'time' => '3 months ago', 'link' => '#'],
                ]],
            ],
        ],
        'footer' => [
            'title' => 'ফুটার',
            'fields' => [
                'newsletter_pre' => ['label' => 'নিউজলেটার ছোট লেখা', 'type' => 'text', 'default' => 'Get exclusive updates'],
                'newsletter_title' => ['label' => 'নিউজলেটার টাইটেল', 'type' => 'text', 'default' => 'Sign up to receive our newsletter'],
                'newsletter_button' => ['label' => 'নিউজলেটার বাটন', 'type' => 'text', 'default' => 'Subscribe'],
                'about' => ['label' => 'ফুটারের বিবরণ', 'type' => 'textarea', 'default' => 'Websites, software and apps for growing businesses. Made with care in Dhaka since 2017.'],
                'col1_title' => ['label' => 'কলাম ১ টাইটেল', 'type' => 'text', 'default' => 'Our services'],
                'col1_links' => ['label' => 'কলাম ১ লিংক (প্রতি লাইনে: লেখা | লিংক)', 'type' => 'textarea', 'default' => "Website development | #app-services\nE-commerce stores | #app-services\nCustom software | #app-services\nMobile apps | #app-services\nDigital marketing | #app-services"],
                'col2_title' => ['label' => 'কলাম ২ টাইটেল', 'type' => 'text', 'default' => 'Company'],
                'col2_links' => ['label' => 'কলাম ২ লিংক (প্রতি লাইনে: লেখা | লিংক)', 'type' => 'textarea', 'default' => "About us | #app-about\nProjects | #app-work\nTestimonials | #app-testimonial\nLatest blogs | #app-blog"],
                'address_title' => ['label' => 'ঠিকানার টাইটেল', 'type' => 'text', 'default' => 'Address'],
                'address' => ['label' => 'পূর্ণ ঠিকানা', 'type' => 'textarea', 'default' => 'House 12, Road 7, Mohammadpur, Dhaka 1207, Bangladesh.'],
                'hours_title' => ['label' => 'সময়ের টাইটেল', 'type' => 'text', 'default' => 'Opening hours'],
                'hours' => ['label' => 'খোলার সময় (প্রতি লাইনে: দিন | সময়)', 'type' => 'textarea', 'default' => "Sat – Thu | 10:00 – 20:00\nFriday | Closed"],
                'copyright' => ['label' => 'কপিরাইট লেখা', 'type' => 'text', 'default' => 'Copyright © {year} Nexora Labs. All rights reserved.'],
                'legal_links' => ['label' => 'নিচের লিংক (প্রতি লাইনে: লেখা | লিংক)', 'type' => 'textarea', 'default' => "Terms & Conditions | #\nPrivacy | #"],
            ],
        ],
        'quote' => [
            'title' => 'কোট ফর্ম (পপআপ)',
            'fields' => [
                'title' => ['label' => 'টাইটেল', 'type' => 'text', 'default' => 'Complete the form and we’ll get back to you soon.'],
                'text' => ['label' => 'বিবরণ', 'type' => 'textarea', 'default' => 'Tell us about your project and our team will reach out within one working day.'],
                'services' => ['label' => 'সার্ভিসের অপশন (প্রতি লাইনে একটা)', 'type' => 'textarea', 'default' => "Website development\nE-commerce store\nCustom software / ERP\nMobile app\nUI/UX & branding\nDigital marketing"],
                'budgets' => ['label' => 'বাজেটের অপশন (প্রতি লাইনে একটা)', 'type' => 'textarea', 'default' => "Under ৳25,000\n৳25,000 – ৳75,000\n৳75,000 – ৳2,00,000\nAbove ৳2,00,000"],
                'success' => ['label' => 'পাঠানোর পর মেসেজ', 'type' => 'text', 'default' => 'Thank you! We received your request and will contact you soon.'],
            ],
        ],
    ];
}

function defaults(): array
{
    $out = [];
    foreach (schema() as $key => $section) {
        foreach ($section['fields'] as $name => $field) {
            $out[$key][$name] = $field['default'] ?? ($field['type'] === 'repeater' ? [] : '');
        }
    }
    return $out;
}

function content(): array
{
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    $data = [];
    if (is_file(DATA_FILE)) {
        $data = json_decode((string) file_get_contents(DATA_FILE), true) ?: [];
    }
    $cache = defaults();
    foreach ($cache as $key => $section) {
        if (isset($data[$key]) && is_array($data[$key])) {
            $cache[$key] = array_merge($section, array_intersect_key($data[$key], $section));
        }
    }
    return $cache;
}

function write_json(string $file, array $data): bool
{
    $tmp = $file . '.tmp';
    $ok = file_put_contents($tmp, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX) !== false;
    return $ok && rename($tmp, $file);
}

function save_section(string $key, array $values): bool
{
    $data = is_file(DATA_FILE) ? (json_decode((string) file_get_contents(DATA_FILE), true) ?: []) : [];
    $data[$key] = $values;
    return write_json(DATA_FILE, $data);
}

function messages(): array
{
    if (!is_file(MESSAGES_FILE)) {
        return [];
    }
    return json_decode((string) file_get_contents(MESSAGES_FILE), true) ?: [];
}

function add_message(array $message): bool
{
    $all = messages();
    array_unshift($all, $message + ['id' => bin2hex(random_bytes(6)), 'time' => date('Y-m-d H:i'), 'read' => false]);
    return write_json(MESSAGES_FILE, array_slice($all, 0, 2000));
}

/** Stores an uploaded image and returns its site-relative path, or null. */
function store_upload(array $file): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        return null;
    }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'], true) || $file['size'] > 8 * 1024 * 1024) {
        return null;
    }
    if ($ext === 'svg') {
        $svg = (string) file_get_contents($file['tmp_name']);
        if (stripos($svg, '<svg') === false || preg_match('/<script|on\w+\s*=|javascript:/i', $svg)) {
            return null;
        }
    } elseif (!@getimagesize($file['tmp_name'])) {
        return null;
    }
    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0775, true);
    }
    $name = date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . '/' . $name)) {
        return null;
    }
    downscale(UPLOAD_DIR . '/' . $name, $ext);
    return 'uploads/' . $name;
}

function downscale(string $path, string $ext, int $max = 1920): void
{
    $readers = ['jpg' => 'imagecreatefromjpeg', 'jpeg' => 'imagecreatefromjpeg', 'png' => 'imagecreatefrompng', 'webp' => 'imagecreatefromwebp'];
    if (!isset($readers[$ext]) || !function_exists($readers[$ext])) {
        return;
    }
    $size = @getimagesize($path);
    if (!$size || $size[0] <= $max || $size[0] * $size[1] > 50000000) {
        return;
    }
    $src = @$readers[$ext]($path);
    if (!$src) {
        return;
    }
    $h = (int) round($size[1] * $max / $size[0]);
    $dst = imagecreatetruecolor($max, $h);
    imagealphablending($dst, false);
    imagesavealpha($dst, true);
    imagecopyresampled($dst, $src, 0, 0, 0, 0, $max, $h, $size[0], $size[1]);
    match ($ext) {
        'png' => imagepng($dst, $path, 8),
        'webp' => imagewebp($dst, $path, 82),
        default => imagejpeg($dst, $path, 82),
    };
}

function admin_password_hash(): ?string
{
    if (!is_file(CONFIG_FILE)) {
        return null;
    }
    $config = include CONFIG_FILE;
    return is_array($config) ? ($config['password_hash'] ?? null) : null;
}

function set_admin_password(string $password): bool
{
    $php = "<?php\nreturn " . var_export(['password_hash' => password_hash($password, PASSWORD_DEFAULT)], true) . ";\n";
    return file_put_contents(CONFIG_FILE, $php, LOCK_EX) !== false;
}
