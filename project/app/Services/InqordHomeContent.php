<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/**
 * Content for the Inqord homepage design. The schema drives both the admin
 * editor and the defaults, which mirror the original template text 1:1.
 */
class InqordHomeContent
{
    private ?array $cache = null;

    public function file(): string
    {
        return storage_path('app/inqord-home.json');
    }

    /** Web root that serves /assets (index.php sits one level above the Laravel app). */
    public function assetDir(): string
    {
        return dirname(base_path()) . '/assets/inqord';
    }

    public function all(): array
    {
        if ($this->cache !== null) {
            return $this->cache;
        }
        $saved = is_file($this->file()) ? (json_decode((string) file_get_contents($this->file()), true) ?: []) : [];
        $data = $this->defaults();
        foreach ($data as $key => $section) {
            if (isset($saved[$key]) && is_array($saved[$key])) {
                $data[$key] = array_merge($section, array_intersect_key($saved[$key], $section));
            }
        }
        return $this->cache = $data;
    }

    public function defaults(): array
    {
        $out = [];
        foreach ($this->schema() as $key => $section) {
            foreach ($section['fields'] as $name => $field) {
                $out[$key][$name] = $field['default'] ?? ($field['type'] === 'repeater' ? [] : '');
            }
        }
        return $out;
    }

    public function save(string $section, array $values): bool
    {
        $saved = is_file($this->file()) ? (json_decode((string) file_get_contents($this->file()), true) ?: []) : [];
        $saved[$section] = $values;
        $tmp = $this->file() . '.tmp';
        $ok = file_put_contents($tmp, json_encode($saved, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX) !== false
            && rename($tmp, $this->file());
        $this->cache = null;
        return $ok;
    }

    /**
     * Stores an uploaded image via AdminImageUploadService (local folder or
     * Supabase bucket, per MEDIA_STORAGE) and returns its /media/ path.
     * Older saved values (uploads/..., images/...) still render via img().
     */
    public function storeUpload(UploadedFile $file): ?string
    {
        $ext = strtolower($file->getClientOriginalExtension());
        if (!$file->isValid() || !in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'], true) || $file->getSize() > 8 * 1024 * 1024) {
            return null;
        }
        if ($ext === 'svg') {
            $svg = (string) file_get_contents($file->getRealPath());
            if (stripos($svg, '<svg') === false || preg_match('/<script|on\w+\s*=|javascript:/i', $svg)) {
                return null;
            }
        } elseif (!@getimagesize($file->getRealPath())) {
            return null;
        }
        $name = date('Ymd_His') . '_' . Str::lower(Str::random(8)) . '.' . $ext;
        try {
            app(AdminImageUploadService::class)->storePublicContents(
                (string) file_get_contents($file->getRealPath()),
                'assets/images/inqord/uploads',
                $name
            );
        } catch (\Throwable) {
            return null;
        }
        return '/media/images/inqord/uploads/' . $name;
    }

    public function storeFromLibraryPath(string $relativePath): ?string
    {
        $ext = strtolower(pathinfo($relativePath, PATHINFO_EXTENSION) ?: 'webp');
        if (! in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'], true)) {
            return null;
        }

        try {
            // Works for local and bucket-only library files alike.
            $name = app(AdminImageUploadService::class)
                ->copyPublicFromRelative($relativePath, 'assets/images/inqord/uploads');
        } catch (\Throwable) {
            return null;
        }

        return '/media/images/inqord/uploads/' . $name;
    }

    /* ---------------- render helpers ---------------- */

    public function img($path): string
    {
        $path = trim((string) $path);
        if ($path === '') {
            return '';
        }
        if (preg_match('#^(https?:)?//#i', $path)) {
            return $path;
        }
        // New uploads are stored as /media/images/inqord/uploads/... paths.
        if (str_starts_with($path, '/') || str_starts_with($path, 'media/')) {
            return url(ltrim($path, '/'));
        }
        return url('assets/inqord/' . ltrim($path, '/'));
    }

    public function link($url): string
    {
        $url = trim((string) $url);
        if ($url === '' || preg_match('/^\s*(javascript|data|vbscript):/i', $url)) {
            return '#';
        }
        return preg_match('#^(https?:|mailto:|tel:|\#|//)#i', $url) ? $url : url($url);
    }

    /** "Leading with [technology]" -> <span>technology</span>; newlines -> <br>. */
    public function hl($value, string $spanAttr = ''): string
    {
        $html = e((string) $value);
        $html = preg_replace('/\[(.+?)\]/u', '<span' . $spanAttr . '>$1</span>', $html);
        return nl2br($html, false);
    }

    public function plain($value): string
    {
        return trim(preg_replace('/\s+/', ' ', str_replace(['[', ']'], '', (string) $value)));
    }

    public function lines($value): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $value)), 'strlen'));
    }

    /** "Label | url" lines. */
    public function links($value): array
    {
        $out = [];
        foreach ($this->lines($value) as $line) {
            [$label, $url] = array_pad(array_map('trim', explode('|', $line, 2)), 2, '');
            $out[] = ['label' => $label, 'url' => $url];
        }
        return $out;
    }

    /**
     * Submenu text -> tree. "## Title" starts a mega-menu column, "- Label | url" nests
     * under the previous item, "Label | url" is a normal item.
     */
    public function submenu($value): array
    {
        $columns = [];
        $items = [];
        $current = null;
        foreach ($this->lines($value) as $line) {
            if (str_starts_with($line, '##')) {
                $columns[] = ['title' => trim(substr($line, 2)), 'items' => []];
                continue;
            }
            $nested = str_starts_with($line, '-');
            [$label, $url] = array_pad(array_map('trim', explode('|', ltrim($line, '- '), 2)), 2, '');
            $entry = ['label' => $label, 'url' => $url, 'children' => []];
            if ($columns) {
                $columns[count($columns) - 1]['items'][] = $entry;
            } elseif ($nested && $current !== null) {
                $items[$current]['children'][] = $entry;
            } else {
                $items[] = $entry;
                $current = count($items) - 1;
            }
        }
        return ['columns' => $columns, 'items' => $items];
    }

    public function color($value, string $fallback): string
    {
        return preg_match('/^#[0-9a-fA-F]{3,8}$/', (string) $value) ? $value : $fallback;
    }

    /* ---------------- schema ---------------- */

    public function schema(): array
    {
        $icons = 'flaticon-personal-information, flaticon-user-groups, flaticon-expertise, flaticon-settings, flaticon-clock, flaticon-award, flaticon-check-box অথবা Font Awesome (fas fa-...)';

        return [
            'general' => [
                'title' => 'সাধারণ সেটিংস',
                'fields' => [
                    'site_title' => ['label' => 'সাইটের টাইটেল (ব্রাউজার ট্যাব)', 'type' => 'text', 'default' => 'SafeDev Technologies'],
                    'meta_description' => ['label' => 'Meta description (SEO)', 'type' => 'textarea', 'default' => 'SafeDev Technologies is a software development company in Dhaka, Bangladesh building custom software, web apps, mobile apps, AI automation, SaaS products, and API & cloud solutions.'],
                    'meta_keywords' => ['label' => 'Meta keywords (SEO)', 'type' => 'textarea', 'default' => 'SafeDev Technologies, custom software development, web application development, mobile app development, AI automation, SaaS development, API integration, cloud solutions, Dhaka Bangladesh'],
                    'logo' => ['label' => 'লোগো (হেডার)', 'type' => 'image', 'default' => 'uploads/safedev-logo.png'],
                    'footer_logo' => ['label' => 'লোগো (ফুটার)', 'type' => 'image', 'default' => 'uploads/safedev-logo.png'],
                    'favicon' => ['label' => 'Favicon', 'type' => 'image', 'default' => 'uploads/safedev-favicon.png'],
                    'logo_height' => ['label' => 'হেডার লোগোর উচ্চতা — কম্পিউটার (px, যেমন 60)', 'type' => 'text', 'default' => '60'],
                    'logo_height_mobile' => ['label' => 'হেডার লোগোর উচ্চতা — মোবাইল (px, যেমন 42)', 'type' => 'text', 'default' => '42'],
                    'footer_logo_height' => ['label' => 'ফুটার লোগোর উচ্চতা (px, যেমন 60)', 'type' => 'text', 'default' => '60'],
                    'color_skin' => ['label' => 'প্রধান রং (বাটন, হাইলাইট)', 'type' => 'color', 'default' => '#fec418'],
                    'color_dark' => ['label' => 'গাঢ় রং (হেডার, হেডিং, ফুটার)', 'type' => 'color', 'default' => '#1e1e1e'],
                    'color_grey' => ['label' => 'হালকা ব্যাকগ্রাউন্ড রং', 'type' => 'color', 'default' => '#f7f5ef'],
                    'show_topbar' => ['label' => 'টপবার দেখাবে', 'type' => 'toggle', 'default' => '1'],
                    'email' => ['label' => 'টপবার ইমেইল', 'type' => 'text', 'default' => 'hello@safedevtech.com'],
                    'address_short' => ['label' => 'টপবার ঠিকানা', 'type' => 'text', 'default' => 'Dhaka, Bangladesh'],
                    'phone' => ['label' => 'টপবার ফোন (দেখানোর লেখা)', 'type' => 'text', 'default' => '+8809697775391'],
                    'phone_link' => ['label' => 'টপবার ফোন (কল করার নম্বর)', 'type' => 'text', 'default' => '+8809697775391'],
                    'socials' => ['label' => 'সোশ্যাল লিংক', 'type' => 'repeater', 'fields' => [
                        'icon' => ['label' => 'টপবারের আইকন ক্লাস', 'type' => 'text'],
                        'footer_icon' => ['label' => 'ফুটারের আইকন ক্লাস', 'type' => 'text'],
                        'link' => ['label' => 'লিংক', 'type' => 'text'],
                    ], 'default' => [
                        ['icon' => 'flaticon-facebook', 'footer_icon' => 'fa fa-facebook', 'link' => '#'],
                        ['icon' => 'flaticon-instagram', 'footer_icon' => 'fa fa-instagram', 'link' => '#'],
                        ['icon' => 'flaticon-twitter', 'footer_icon' => 'flaticon-twitter', 'link' => '#'],
                        ['icon' => 'ti-pinterest', 'footer_icon' => 'ti-pinterest', 'link' => '#'],
                    ]],
                    'show_login' => ['label' => 'হেডারে লগইন/ড্যাশবোর্ড বাটন দেখাবে', 'type' => 'toggle', 'default' => '1'],
                    'login_text' => ['label' => 'লগইন বাটনের লেখা', 'type' => 'text', 'default' => 'Sign In'],
                    'dashboard_text' => ['label' => 'ড্যাশবোর্ড বাটনের লেখা (লগইন করা থাকলে)', 'type' => 'text', 'default' => 'Dashboard'],
                    'show_language' => ['label' => 'টপবারে বাংলা/English বাটন দেখাবে', 'type' => 'toggle', 'default' => '0'],
                    'show_live_chat' => ['label' => 'লাইভ চ্যাট বাটন দেখাবে', 'type' => 'toggle', 'default' => '1'],
                    'tab_home' => ['label' => 'মোবাইলের নিচের মেনু — Home', 'type' => 'text', 'default' => 'Home'],
                    'tab_about' => ['label' => 'মোবাইলের নিচের মেনু — About', 'type' => 'text', 'default' => 'About'],
                    'tab_services' => ['label' => 'মোবাইলের নিচের মেনু — Services', 'type' => 'text', 'default' => 'Services'],
                    'tab_work' => ['label' => 'মোবাইলের নিচের মেনু — Work', 'type' => 'text', 'default' => 'Work'],
                    'tab_contact' => ['label' => 'মোবাইলের নিচের মেনু — Contact', 'type' => 'text', 'default' => 'Contact'],
                ],
            ],
            'menu' => [
                'title' => 'মেনু',
                'fields' => [
                    'items' => ['label' => 'মেনু আইটেম', 'type' => 'repeater', 'hint' => 'সাবমেনু: প্রতি লাইনে "লেখা | লিংক"। "- " দিয়ে শুরু করলে আগের লাইনের ভেতরে যাবে। "## কলামের নাম" দিলে বড় মেগা-মেনু কলাম হবে।', 'fields' => [
                        'label' => ['label' => 'লেখা', 'type' => 'text'],
                        'url' => ['label' => 'লিংক', 'type' => 'text'],
                        'submenu' => ['label' => 'সাবমেনু (ঐচ্ছিক)', 'type' => 'textarea'],
                    ], 'default' => [
                        ['label' => 'Home', 'url' => '/', 'submenu' => "Multisites | #\n- NextGen tech solutions | /\n- AI for enterprises | /\n- Secure & Scalable IT | /\n- Empower with IT | /\n- Smart IT Automation | /"],
                        ['label' => 'Explore', 'url' => '#', 'submenu' => "## Page List 01\nWho we are | /about\nIT & AI expertise | /service\nMeet the experts | /team\nGet in touch | /contact\nTech support Q&A | /contact\nChoose your package | /priceing\n404 – Page not found | #\n## Other pages\nInitial consultation | /freeconsultant\nDesign & Development | /service\nDevelopment IT strategy | /service\nTesting support | /service\nBlog details | #\nPortfolio details | /portfolio\nService details | /service\nTeam details | /team\n## Our solutions\nCloud solutions | /service\nCyber security | /service\nData security | /service\nIT consulting | /service\nNetwork security | /service\nSecure data backup | /service\nData migration | /service\n## Case studies\nCloud computing | /portfolio\nDigital innovators | /portfolio\nInnovative technology | /portfolio\nTechnology innovative | /portfolio\nProduct promotion | /portfolio\nStartup ventures | /portfolio"],
                        ['label' => 'Solutions', 'url' => '/service', 'submenu' => ''],
                        ['label' => 'Case studies', 'url' => '#', 'submenu' => "Grid view | #\n- Portfolio grid col 2 | /portfolio\n- Portfolio grid col 3 | /portfolio\nFullwide portfolio view | /portfolio\nSortable portfolio view | /portfolio\nSingle detail style | /portfolio"],
                        ['label' => 'Tech news', 'url' => '#', 'submenu' => "Blog classic | #\nBlog grid view | #\n- Blog grid col 2 | #\n- Blog grid col 3 | #\nFullwide blog view | #\nSingle blog  details | #"],
                    ]],
                    'mega_image' => ['label' => 'মেগা-মেনুর ব্যানার ছবি', 'type' => 'image', 'default' => 'images/menu_banner.png'],
                    'mega_title' => ['label' => 'মেগা-মেনুর ব্যানার লেখা', 'type' => 'textarea', 'default' => "Focus on growth.\nLeave technology to us."],
                    'mega_button' => ['label' => 'মেগা-মেনুর বাটন লেখা', 'type' => 'text', 'default' => 'Start a conversation'],
                    'mega_link' => ['label' => 'মেগা-মেনুর বাটন লিংক', 'type' => 'text', 'default' => '/contact'],
                ],
            ],
            'hero' => [
                'title' => 'হিরো স্লাইডার',
                'fields' => [
                    'enabled' => ['label' => 'সেকশন দেখাবে', 'type' => 'toggle', 'default' => '1'],
                    'slides' => ['label' => 'স্লাইড', 'type' => 'repeater', 'hint' => 'ছবি ১৯২০×৭০০ সাইজের দিন। লেখাগুলো ঐচ্ছিক — ফাঁকা রাখলে শুধু ছবি দেখাবে (ডেমোর মতো)।', 'fields' => [
                        'image' => ['label' => 'ব্যানার ছবি (কম্পিউটার)', 'type' => 'image'],
                        'mobile_image' => ['label' => 'ব্যানার ছবি (মোবাইল, লম্বা ৯:১৬ — ঐচ্ছিক)', 'type' => 'image'],
                        'subtitle' => ['label' => 'ছোট লেখা (ঐচ্ছিক)', 'type' => 'text'],
                        'title' => ['label' => 'বড় টাইটেল (ঐচ্ছিক)', 'type' => 'textarea'],
                        'text' => ['label' => 'বিবরণ (ঐচ্ছিক)', 'type' => 'textarea'],
                        'button_text' => ['label' => 'বাটন ১ লেখা (ঐচ্ছিক)', 'type' => 'text'],
                        'button_link' => ['label' => 'বাটন ১ লিংক', 'type' => 'text'],
                        'button2_text' => ['label' => 'বাটন ২ লেখা (ঐচ্ছিক)', 'type' => 'text'],
                        'button2_link' => ['label' => 'বাটন ২ লিংক', 'type' => 'text'],
                    ], 'default' => [
                        ['image' => 'images/slider/slider_2.png', 'subtitle' => '', 'title' => '', 'button_text' => '', 'button_link' => ''],
                        ['image' => 'images/slider/slider_1.jpg', 'subtitle' => '', 'title' => '', 'button_text' => '', 'button_link' => ''],
                        ['image' => 'images/slider/slider_3.png', 'subtitle' => '', 'title' => '', 'button_text' => '', 'button_link' => ''],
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
                        ['icon' => 'flaticon-personal-information', 'title' => 'Trusted services', 'text' => 'Providing trusted IT services with a proven track record of reliability.'],
                        ['icon' => 'flaticon-user-groups', 'title' => 'Dedicated members', 'text' => 'Driven by a team of dedicated professionals committed.'],
                        ['icon' => 'flaticon-expertise', 'title' => '18+ Year experience', 'text' => 'Delivering reliable IT services backed by 18+ years of industry experience.'],
                    ]],
                    'image' => ['label' => 'বড় ছবি', 'type' => 'image', 'default' => 'images/single-img-5.jpg'],
                    'subtitle' => ['label' => 'সাবটাইটেল', 'type' => 'text', 'default' => 'About us'],
                    'title' => ['label' => 'টাইটেল', 'type' => 'textarea', 'default' => 'Leading with [technology] delivering with trust.'],
                    'text' => ['label' => 'বিবরণ', 'type' => 'textarea', 'default' => 'Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore amet euit fugiat pariatur. Excepteur sint occaecat cupidatat non proident.'],
                    'points' => ['label' => 'চেক পয়েন্ট', 'type' => 'repeater', 'fields' => [
                        'title' => ['label' => 'টাইটেল', 'type' => 'text'],
                        'text' => ['label' => 'লেখা', 'type' => 'text'],
                    ], 'default' => [
                        ['title' => 'Dedicated 24/7 support', 'text' => 'Duis eleifend molestie leo atie'],
                        ['title' => 'Agile & fast working', 'text' => 'Duis eleifend molestie leo atie'],
                    ]],
                    'call_title' => ['label' => 'কল বক্সের টাইটেল', 'type' => 'text', 'default' => 'Call to ask any question:'],
                    'call_phone' => ['label' => 'কল বক্সের নম্বর', 'type' => 'text', 'default' => '123-4567-890'],
                    'call_note' => ['label' => 'কল বক্সের নোট', 'type' => 'text', 'default' => 'Around-the-Clock service available'],
                ],
            ],
            'services' => [
                'title' => 'সার্ভিস',
                'fields' => [
                    'enabled' => ['label' => 'সেকশন দেখাবে', 'type' => 'toggle', 'default' => '1'],
                    'subtitle' => ['label' => 'সাবটাইটেল', 'type' => 'text', 'default' => 'What we offer'],
                    'title' => ['label' => 'টাইটেল', 'type' => 'textarea', 'default' => "High-impact design and\n[development] service"],
                    'items' => ['label' => 'সার্ভিস', 'type' => 'repeater', 'fields' => [
                        'image' => ['label' => 'আইকন/ছবি', 'type' => 'image'],
                        'title' => ['label' => 'টাইটেল', 'type' => 'text'],
                        'text' => ['label' => 'বিবরণ', 'type' => 'textarea'],
                        'link' => ['label' => 'লিংক', 'type' => 'text'],
                        'button' => ['label' => 'বাটনের লেখা', 'type' => 'text'],
                    ], 'default' => [
                        ['image' => 'images/service/service1.svg', 'title' => 'Custom Software Development', 'text' => 'Custom software development tailored to how your business actually operates—replacing manual workflows that no longer scale.', 'link' => '/service', 'button' => 'Explore service'],
                        ['image' => 'images/service/service2.svg', 'title' => 'Web Application Development', 'text' => 'Web applications and websites that are fast, secure, and built to evolve—reflecting the quality of the business behind them.', 'link' => '/service', 'button' => 'Explore service'],
                        ['image' => 'images/service/service3.svg', 'title' => 'Mobile App Development', 'text' => 'Reliable mobile applications designed for smoother customer experiences and steady iteration from launch to scale.', 'link' => '/service', 'button' => 'Explore service'],
                        ['image' => 'images/service/service4.svg', 'title' => 'AI & Automation Solutions', 'text' => 'Business automation and AI-assisted workflows that remove repetitive manual work and give your team time back.', 'link' => '/service', 'button' => 'Explore service'],
                        ['image' => 'images/service/service5.svg', 'title' => 'SaaS & Digital Product Development', 'text' => 'Product development support for startups and founders—taking your idea from a first working MVP to ongoing iteration.', 'link' => '/service', 'button' => 'Explore service'],
                        ['image' => 'images/service/service6.svg', 'title' => 'API Integration & Cloud Solutions', 'text' => 'Clean API integrations and scalable cloud architecture connecting your systems, payments, and operations seamlessly.', 'link' => '/service', 'button' => 'Explore service'],
                    ]],
                    'bottom_text' => ['label' => 'নিচের লেখা (লিংকের আগে)', 'type' => 'text', 'default' => 'You can also find our'],
                    'bottom_link_text' => ['label' => 'নিচের লিংকের লেখা', 'type' => 'text', 'default' => 'Services'],
                    'bottom_link' => ['label' => 'নিচের লিংক', 'type' => 'text', 'default' => '/service'],
                    'bottom_after' => ['label' => 'নিচের লেখা (লিংকের পরে)', 'type' => 'text', 'default' => 'to contact for the IT consulting.'],
                ],
            ],
            'clients' => [
                'title' => 'ক্লায়েন্ট',
                'fields' => [
                    'enabled' => ['label' => 'সেকশন দেখাবে', 'type' => 'toggle', 'default' => '1'],
                    'verify_image' => ['label' => 'রিভিউ বক্সের ব্যাজ ছবি', 'type' => 'image', 'default' => 'images/verify.png'],
                    'star_image' => ['label' => 'রিভিউ বক্সের স্টার ছবি', 'type' => 'image', 'default' => 'images/star.png'],
                    'review_title' => ['label' => 'রিভিউ বক্সের লেখা', 'type' => 'text', 'default' => '5000+ Client reviews'],
                    'title' => ['label' => 'টাইটেল', 'type' => 'text', 'default' => 'Highly acclaimed company'],
                    'text' => ['label' => 'বিবরণ', 'type' => 'textarea', 'default' => "Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore  amet\npariatur. Excepteur sint occaecat cupidatat non proident."],
                    'button_text' => ['label' => 'বাটনের লেখা', 'type' => 'text', 'default' => 'Request an estimate'],
                    'button_link' => ['label' => 'বাটনের লিংক', 'type' => 'text', 'default' => '/contact'],
                    'brands_title' => ['label' => 'লোগোর উপরের লেখা', 'type' => 'text', 'default' => 'Trusted by leading brands'],
                    'logos' => ['label' => 'ক্লায়েন্ট লোগো', 'type' => 'repeater', 'fields' => [
                        'image' => ['label' => 'লোগো', 'type' => 'image'],
                        'link' => ['label' => 'লিংক (ঐচ্ছিক)', 'type' => 'text'],
                    ], 'default' => [
                        ['image' => 'images/client/client-logo8.png', 'link' => '#'],
                        ['image' => 'images/client/client-logo7.png', 'link' => '#'],
                        ['image' => 'images/client/client-logo7.png', 'link' => '#'],
                        ['image' => 'images/client/client-logo5.png', 'link' => '#'],
                        ['image' => 'images/client/client-8.png', 'link' => '#'],
                        ['image' => 'images/client/client-logo3.png', 'link' => '#'],
                        ['image' => 'images/client/client-logo2.png', 'link' => '#'],
                        ['image' => 'images/client/client-logo1.png', 'link' => '#'],
                    ]],
                ],
            ],
            'process' => [
                'title' => 'কাজের ধাপ',
                'fields' => [
                    'enabled' => ['label' => 'সেকশন দেখাবে', 'type' => 'toggle', 'default' => '1'],
                    'subtitle' => ['label' => 'সাবটাইটেল', 'type' => 'text', 'default' => 'Working process'],
                    'title' => ['label' => 'টাইটেল', 'type' => 'textarea', 'default' => "Explore our best\nproven work [procedure]"],
                    'text' => ['label' => 'বিবরণ', 'type' => 'textarea', 'default' => 'Duis aute irure dolor in reprehenderit in voluptate velit ese cillum reprehenderit pariatur excepteur sint occaecat cupidatat non prop proident,'],
                    'button_text' => ['label' => 'বাটনের লেখা', 'type' => 'text', 'default' => 'Explore more'],
                    'button_link' => ['label' => 'বাটনের লিংক', 'type' => 'text', 'default' => '/contact'],
                    'steps' => ['label' => 'ধাপ', 'type' => 'repeater', 'fields' => [
                        'image' => ['label' => 'ছবি', 'type' => 'image'],
                        'title' => ['label' => 'টাইটেল', 'type' => 'text'],
                        'text' => ['label' => 'লেখা', 'type' => 'textarea'],
                    ], 'default' => [
                        ['image' => 'images/single-img-6.jpg', 'title' => 'Assessment and Planning', 'text' => "In this initial step, the focus is on\nunderstanding the specific needs with"],
                        ['image' => 'images/single-img-7.jpg', 'title' => 'Solution and development', 'text' => "With a plan in place, the development and\nimplementation process begins."],
                        ['image' => 'images/single-img-8.jpg', 'title' => 'Support and Optimization', 'text' => "After the solution is deployed, ongoing are\nessential long-term success."],
                    ]],
                    'marquee' => ['label' => 'চলমান লেখার লাইন (প্রতি লাইনে একটা)', 'type' => 'textarea', 'default' => "Ready to collaborate?\nContact our SaaS startup team\nConnect with confidence"],
                ],
            ],
            'projects' => [
                'title' => 'প্রজেক্ট',
                'fields' => [
                    'enabled' => ['label' => 'সেকশন দেখাবে', 'type' => 'toggle', 'default' => '1'],
                    'subtitle' => ['label' => 'সাবটাইটেল', 'type' => 'text', 'default' => 'Our projects'],
                    'title' => ['label' => 'টাইটেল', 'type' => 'textarea', 'default' => "Featured [projects] we’re\nproud to sharee"],
                    'read_more' => ['label' => 'Read more বাটনের লেখা', 'type' => 'text', 'default' => 'Read more'],
                    'items' => ['label' => 'প্রজেক্ট', 'type' => 'repeater', 'fields' => [
                        'image' => ['label' => 'ছবি', 'type' => 'image'],
                        'category' => ['label' => 'ক্যাটাগরি', 'type' => 'text'],
                        'title' => ['label' => 'নাম', 'type' => 'text'],
                        'link' => ['label' => 'লিংক', 'type' => 'text'],
                    ], 'default' => [
                        ['image' => 'images/portfolio/portfolio-01.png', 'category' => 'Agency', 'title' => 'Digital innovators', 'link' => '/portfolio'],
                        ['image' => 'images/portfolio/portfolio-02.png', 'category' => 'Branding, Design', 'title' => 'Product promotion', 'link' => '/portfolio'],
                        ['image' => 'images/portfolio/portfolio-05.jpg', 'category' => 'Branding, Design', 'title' => 'Product promotion', 'link' => '/portfolio'],
                        ['image' => 'images/portfolio/portfolio-06.jpg', 'category' => 'Design, Technology', 'title' => 'Technology innovative', 'link' => '/portfolio'],
                        ['image' => 'images/portfolio/portfolio-04.png', 'category' => 'Branding, Development', 'title' => 'Cloud computing', 'link' => '/portfolio'],
                        ['image' => 'images/portfolio/portfolio-07.png', 'category' => 'Business, Design, Development', 'title' => 'Innovative technology', 'link' => '/portfolio'],
                    ]],
                ],
            ],
            'testimonials' => [
                'title' => 'টেস্টিমোনিয়াল',
                'fields' => [
                    'enabled' => ['label' => 'সেকশন দেখাবে', 'type' => 'toggle', 'default' => '1'],
                    'subtitle' => ['label' => 'সাবটাইটেল', 'type' => 'text', 'default' => 'Partner feedback'],
                    'title' => ['label' => 'টাইটেল', 'type' => 'textarea', 'default' => "Why leaders trust\n[SafeDev Technologies]"],
                    'text' => ['label' => 'বিবরণ', 'type' => 'textarea', 'default' => 'When your internal team is stretched too thin or manual systems slow growth down, having a transparent engineering partner makes all the difference.'],
                    'review_logo' => ['label' => 'রিভিউ লোগো ছবি', 'type' => 'image', 'default' => 'images/review-logo.png'],
                    'rating_image' => ['label' => 'রেটিং স্টার ছবি', 'type' => 'image', 'default' => 'images/rating.png'],
                    'score' => ['label' => 'রেটিং লেখা', 'type' => 'text', 'default' => 'Client Rating 4.9/5'],
                    'items' => ['label' => 'মতামত', 'type' => 'repeater', 'fields' => [
                        'quote' => ['label' => 'মতামত', 'type' => 'textarea'],
                        'name' => ['label' => 'নাম', 'type' => 'text'],
                        'role' => ['label' => 'পদবি', 'type' => 'text'],
                        'photo' => ['label' => 'ছবি', 'type' => 'image'],
                    ], 'default' => [
                        ['quote' => '“SafeDev Technologies gave us a clear scope from day one, shipped our first working MVP on time, and never forced unnecessary complexity.”', 'name' => 'Tariq Mahmud', 'role' => 'Startup Founder', 'photo' => 'images/testimonial/testimonial02.jpg'],
                        ['quote' => '“We never had to chase them for updates. They replaced three brittle manual workflows with one reliable web platform and automated reporting.”', 'name' => 'Nadia Rahman', 'role' => 'Operations Director', 'photo' => 'images/testimonial/testimonial01.jpg'],
                        ['quote' => '“They recommended a simpler integration that saved us months of build time and budget. Rare honesty from a software partner.”', 'name' => 'Daniel Richards', 'role' => 'Product & Tech Lead', 'photo' => 'images/testimonial/testimonial03.jpg'],
                    ]],
                ],
            ],
            'cta' => [
                'title' => 'CTA সেকশন',
                'fields' => [
                    'enabled' => ['label' => 'সেকশন দেখাবে', 'type' => 'toggle', 'default' => '1'],
                    'title' => ['label' => 'বড় টাইটেল', 'type' => 'textarea', 'default' => "Planning a product or modernising a system?\nLet’s [start a conversation]"],
                    'features' => ['label' => 'ফিচার', 'type' => 'repeater', 'hint' => 'আইকন: ' . $icons, 'fields' => [
                        'icon' => ['label' => 'আইকন ক্লাস', 'type' => 'text'],
                        'title' => ['label' => 'লেখা', 'type' => 'text'],
                    ], 'default' => [
                        ['icon' => 'flaticon-settings', 'title' => 'Honest next steps, no pressure'],
                        ['icon' => 'flaticon-clock', 'title' => 'Plain-language timelines'],
                        ['icon' => 'flaticon-personal-information', 'title' => 'Post-launch maintenance & support'],
                    ]],
                    'button1_text' => ['label' => 'বাটন ১ লেখা', 'type' => 'text', 'default' => 'What we build'],
                    'button1_link' => ['label' => 'বাটন ১ লিংক', 'type' => 'text', 'default' => '/service'],
                    'button2_text' => ['label' => 'বাটন ২ লেখা', 'type' => 'text', 'default' => 'Start a conversation'],
                    'button2_link' => ['label' => 'বাটন ২ লিংক', 'type' => 'text', 'default' => '/contact'],
                ],
            ],
            'blog' => [
                'title' => 'ব্লগ / নিউজ',
                'fields' => [
                    'enabled' => ['label' => 'সেকশন দেখাবে', 'type' => 'toggle', 'default' => '1'],
                    'subtitle' => ['label' => 'সাবটাইটেল', 'type' => 'text', 'default' => 'Insights & updates'],
                    'title' => ['label' => 'টাইটেল', 'type' => 'textarea', 'default' => "Latest engineering & product\n[articles]"],
                    'by_text' => ['label' => 'লেখকের নামের আগের শব্দ', 'type' => 'text', 'default' => 'By'],
                    'items' => ['label' => 'পোস্ট', 'type' => 'repeater', 'fields' => [
                        'image' => ['label' => 'ছবি', 'type' => 'image'],
                        'title' => ['label' => 'টাইটেল', 'type' => 'text'],
                        'categories' => ['label' => 'ক্যাটাগরি (কমা দিয়ে)', 'type' => 'text'],
                        'author' => ['label' => 'লেখক', 'type' => 'text'],
                        'author_photo' => ['label' => 'লেখকের ছবি', 'type' => 'image'],
                        'time' => ['label' => 'সময় (যেমন 2 months ago)', 'type' => 'text'],
                        'link' => ['label' => 'লিংক', 'type' => 'text'],
                    ], 'default' => [
                        ['image' => 'images/blog/blog01.jpg', 'title' => 'Top funding strategies every startup founder should know', 'categories' => 'Cyber data, Digital', 'author' => 'Jane Smith', 'author_photo' => 'images/testimonial/testimonial02.jpg', 'time' => '2 months ago', 'link' => '#'],
                        ['image' => 'images/blog/blog06.jpg', 'title' => 'Marketing strategies to boost your startup’s flow growth', 'categories' => 'Consulting, Finance', 'author' => 'Jane Smith', 'author_photo' => 'images/testimonial/testimonial02.jpg', 'time' => '4 months ago', 'link' => '#'],
                        ['image' => 'images/blog/blog03.jpg', 'title' => 'How to effectively manage cash challenges for startups', 'categories' => 'Digital, Finance', 'author' => 'Jane Smith', 'author_photo' => 'images/testimonial/testimonial02.jpg', 'time' => '4 months ago', 'link' => '#'],
                        ['image' => 'images/blog/blog04.jpg', 'title' => 'Innovative product development techniques for startups', 'categories' => 'Agency, Cyber data', 'author' => 'Jane Smith', 'author_photo' => 'images/testimonial/testimonial02.jpg', 'time' => '4 months ago', 'link' => '#'],
                        ['image' => 'images/blog/blog05.jpg', 'title' => 'Networking tips to grow your startup’s influence and reach', 'categories' => 'Agency, Workplace', 'author' => 'Jane Smith', 'author_photo' => 'images/testimonial/testimonial02.jpg', 'time' => '4 months ago', 'link' => '#'],
                        ['image' => 'images/blog/blog02.jpg', 'title' => 'Leveraging technology to enhance efficiency in startup operations', 'categories' => 'Finance, Workplace', 'author' => 'Jane Smith', 'author_photo' => 'images/testimonial/testimonial02.jpg', 'time' => '4 months ago', 'link' => '#'],
                    ]],
                ],
            ],
            'footer' => [
                'title' => 'ফুটার',
                'fields' => [
                    'newsletter_pre' => ['label' => 'নিউজলেটার ছোট লেখা', 'type' => 'text', 'default' => 'Get exclusive updates'],
                    'newsletter_title' => ['label' => 'নিউজলেটার টাইটেল', 'type' => 'text', 'default' => 'Sign up to receive our newsletter'],
                    'newsletter_placeholder' => ['label' => 'ইমেইল বক্সের লেখা', 'type' => 'text', 'default' => 'Email addess..'],
                    'newsletter_button' => ['label' => 'নিউজলেটার বাটন', 'type' => 'text', 'default' => 'Get started'],
                    'about' => ['label' => 'ফুটারের বিবরণ', 'type' => 'textarea', 'default' => 'SafeDev Technologies is a software development company based in Dhaka, Bangladesh, building reliable custom software, web apps, mobile apps, AI automation, and SaaS systems.'],
                    'col1_title' => ['label' => 'কলাম ১ টাইটেল', 'type' => 'text', 'default' => 'What we build'],
                    'col1_links' => ['label' => 'কলাম ১ লিংক (প্রতি লাইনে: লেখা | লিংক)', 'type' => 'textarea', 'default' => "Custom Software Development | /service\nWeb Application Development | /service\nMobile App Development | /service\nAI & Automation Solutions | /service\nSaaS & Digital Product Development | /service\nAPI Integration & Cloud Solutions | /service"],
                    'col2_title' => ['label' => 'কলাম ২ টাইটেল', 'type' => 'text', 'default' => 'Company'],
                    'col2_links' => ['label' => 'কলাম ২ লিংক (প্রতি লাইনে: লেখা | লিংক)', 'type' => 'textarea', 'default' => "About Us | /about\nFree Consultation | /freeconsultant\nPortfolio | /portfolio\nPricing | /priceing\nContact Us | /contact\nBlog | /blog"],
                    'address_title' => ['label' => 'ঠিকানার টাইটেল', 'type' => 'text', 'default' => 'Headquarters & Email'],
                    'address' => ['label' => 'পূর্ণ ঠিকানা', 'type' => 'textarea', 'default' => "Dhaka, Bangladesh\nhello@safedevtech.com"],
                    'hours_title' => ['label' => 'সময়ের টাইটেল', 'type' => 'text', 'default' => 'Support & Hours'],
                    'hours' => ['label' => 'খোলার সময় (প্রতি লাইনে: দিন | সময়)', 'type' => 'textarea', 'default' => "Sun - Thu | 10.00 - 19.00 (BST)\nResponse time | Within 1 business day"],
                    'copyright_before' => ['label' => 'কপিরাইট (নামের আগে, {year} = চলতি বছর)', 'type' => 'text', 'default' => 'Copyright © {year}'],
                    'copyright_name' => ['label' => 'কপিরাইট নাম', 'type' => 'text', 'default' => 'SafeDev Technologies'],
                    'copyright_link' => ['label' => 'কপিরাইট নামের লিংক', 'type' => 'text', 'default' => '/'],
                    'copyright_after' => ['label' => 'কপিরাইট (নামের পরে)', 'type' => 'text', 'default' => '. Focus on Growth. Leave Technology to Us.'],
                    'legal_links' => ['label' => 'নিচের লিংক (প্রতি লাইনে: লেখা | লিংক)', 'type' => 'textarea', 'default' => "Terms of Service | /terms-of-service\nPrivacy Policy | /privacy-policy\nData Deletion | /data-deletion"],
                ],
            ],
            'quote' => [
                'title' => 'কোট ফর্ম (পপআপ)',
                'fields' => [
                    'title' => ['label' => 'টাইটেল', 'type' => 'text', 'default' => 'Start a conversation with SafeDev Technologies.'],
                    'text' => ['label' => 'বিবরণ', 'type' => 'textarea', 'default' => 'Tell us where technology is holding your business back. We will respond with honest next steps.'],
                    'start_options' => ['label' => 'Project start time অপশন (প্রতি লাইনে একটা)', 'type' => 'textarea', 'default' => "Immediately\n1-3 months\nJust exploring"],
                    'services' => ['label' => 'Services required অপশন (প্রতি লাইনে একটা)', 'type' => 'textarea', 'default' => "Custom Software Development\nWeb Application Development\nMobile App Development\nAI & Automation Solutions\nSaaS & Digital Product Development\nAPI Integration & Cloud Solutions"],
                    'budgets' => ['label' => 'Budget অপশন (প্রতি লাইনে একটা)', 'type' => 'textarea', 'default' => "Under $50,000\n$50k-$100k\n$100k-$200k\nAbove $200k"],
                    'l_first' => ['label' => 'নাম — লেবেল', 'type' => 'text', 'default' => 'Your name *'],
                    'p_first' => ['label' => 'নাম — বক্সের লেখা', 'type' => 'text', 'default' => 'Your name'],
                    'l_email' => ['label' => 'ইমেইল — লেবেল', 'type' => 'text', 'default' => 'Your email *'],
                    'p_email' => ['label' => 'ইমেইল — বক্সের লেখা', 'type' => 'text', 'default' => 'Your email address'],
                    'l_last' => ['label' => 'শেষ নাম — লেবেল', 'type' => 'text', 'default' => 'Your last*'],
                    'p_last' => ['label' => 'শেষ নাম — বক্সের লেখা', 'type' => 'text', 'default' => 'Last name'],
                    'l_company' => ['label' => 'কোম্পানি — লেবেল', 'type' => 'text', 'default' => 'Company name'],
                    'p_company' => ['label' => 'কোম্পানি — বক্সের লেখা', 'type' => 'text', 'default' => 'Your company '],
                    'l_phone' => ['label' => 'ফোন — লেবেল', 'type' => 'text', 'default' => 'Your number*'],
                    'p_phone' => ['label' => 'ফোন — বক্সের লেখা', 'type' => 'text', 'default' => 'Your number'],
                    'l_website' => ['label' => 'ওয়েবসাইট — লেবেল', 'type' => 'text', 'default' => 'Current website URL (if applicable)'],
                    'p_website' => ['label' => 'ওয়েবসাইট — বক্সের লেখা', 'type' => 'text', 'default' => 'Website name'],
                    'l_start' => ['label' => 'শুরুর সময় — লেবেল', 'type' => 'text', 'default' => 'Project start time'],
                    'p_start' => ['label' => 'শুরুর সময় — প্রথম অপশন', 'type' => 'text', 'default' => 'Site Completion deadline*'],
                    'l_services' => ['label' => 'সার্ভিস — লেবেল', 'type' => 'text', 'default' => 'Services required'],
                    'l_items' => ['label' => 'আইটেম — লেবেল', 'type' => 'text', 'default' => 'Create items for your navigation bar'],
                    'p_items' => ['label' => 'আইটেম — বক্সের লেখা', 'type' => 'text', 'default' => 'Your items'],
                    'l_budget' => ['label' => 'বাজেট — লেবেল', 'type' => 'text', 'default' => 'What is your budget?'],
                    'p_budget' => ['label' => 'বাজেট — প্রথম অপশন', 'type' => 'text', 'default' => 'select your budget?'],
                    'l_message' => ['label' => 'মন্তব্য — লেবেল', 'type' => 'text', 'default' => 'Additional comments'],
                    'p_message' => ['label' => 'মন্তব্য — বক্সের লেখা', 'type' => 'text', 'default' => 'Anything else we should know?'],
                    'btn_next' => ['label' => 'Next বাটন', 'type' => 'text', 'default' => 'Next'],
                    'btn_prev' => ['label' => 'Previous বাটন', 'type' => 'text', 'default' => 'Previous'],
                    'btn_submit' => ['label' => 'Submit বাটন', 'type' => 'text', 'default' => 'Submit'],
                ],
            ],
        ];
    }
}
