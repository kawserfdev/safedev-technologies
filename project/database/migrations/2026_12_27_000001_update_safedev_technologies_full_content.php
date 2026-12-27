<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('generalsettings')) {
            $columns = [
                'title' => 'SafeDev Technologies',
                'email' => 'hello@safedevtech.com',
                'address' => 'Dhaka, Bangladesh',
                'from_email' => 'hello@safedevtech.com',
                'from_name' => 'SafeDev Technologies',
                'logo' => 'safedev-logo.png',
                'footer_logo' => 'safedev-logo.png',
                'favicon' => 'safedev-favicon.png',
                'theme_color' => '#fec418',
                'footer_color' => '#121212',
                'copyright_color' => '#1e1e1e',
                'copyright_text' => '© 2026 SafeDev Technologies. Focus on Growth. Leave Technology to Us.',
                'footer_text' => 'SafeDev Technologies is a software development company based in Dhaka, Bangladesh, helping founders, CEOs, CTOs and businesses build reliable software, web applications, mobile apps, AI automation, and SaaS systems.',
                'footer_details' => 'Focus on growth. Leave technology to us. Reliable engineering from Dhaka, Bangladesh.',
                'tags' => 'SafeDev Technologies, Custom Software Development, Web Application Development, Mobile App Development, AI & Automation Solutions, SaaS & Digital Product Development, API Integration & Cloud Solutions, Dhaka Bangladesh',
                'nameserver1' => 'ns1.safedevtech.com',
                'nameserver2' => 'ns2.safedevtech.com',
            ];

            $updates = [];
            foreach ($columns as $column => $value) {
                if (Schema::hasColumn('generalsettings', $column)) {
                    $updates[$column] = $value;
                }
            }

            if ($updates !== []) {
                DB::table('generalsettings')->update($updates);
            }
        }

        if (Schema::hasTable('frontend_theme_settings')) {
            DB::table('frontend_theme_settings')->where('id', 1)->update([
                'settings' => null,
                'updated_at' => now(),
            ]);
        }

        if (Schema::hasTable('section_contents')) {
            DB::table('section_contents')->where('section_key', 'service_section')->update([
                'title' => 'What we build for growing businesses',
                'subtitle' => 'SafeDev Technologies is your engineering partner in Dhaka, Bangladesh — building custom software, web applications, mobile apps, AI automation, SaaS products, and API & cloud solutions.',
                'updated_at' => now(),
            ]);
        }

        if (Schema::hasTable('about_section_contents')) {
            $aboutRow = DB::table('about_section_contents')->where('id', 1)->first();
            if ($aboutRow) {
                $heroData = $aboutRow->hero_data;
                if (is_string($heroData) && str_contains($heroData, 'creativedesign.com.bd')) {
                    $heroData = str_replace('ecom1.creativedesign.com.bd', 'app.safedevtech.com', $heroData);
                }

                DB::table('about_section_contents')->where('id', 1)->update([
                    'title' => 'Focus on growth. Leave technology to us.',
                    'subtitle' => 'SafeDev Technologies is a software development company based in Dhaka, Bangladesh, working with startup founders, CEOs, CTOs and business owners internationally who need reliable technology built — without having to build and manage a full in-house engineering team.',
                    'hero_badge' => 'SafeDev Technologies • Dhaka, Bangladesh',
                    'hero_data' => $heroData,
                    'updated_at' => now(),
                ]);
            }
        }

        if (Schema::hasTable('why_choose_us') && Schema::hasColumn('why_choose_us', 'title')) {
            $pillars = [
                [
                    'title' => 'Clear scope & honest timelines',
                    'description' => 'Clear scope before we start, honest timelines explained in plain language, and regular updates you never have to chase.',
                    'icon' => 'fas fa-clipboard-check',
                ],
                [
                    'title' => 'Built for your business case',
                    'description' => 'Technology choices made for your business case — not for novelty — with simpler solutions recommended whenever better.',
                    'icon' => 'fas fa-cogs',
                ],
                [
                    'title' => 'Ongoing post-launch support',
                    'description' => 'Ongoing maintenance, improvement and technical support so your customers get a smoother experience and you focus on growth.',
                    'icon' => 'fas fa-headset',
                ],
            ];

            $existingIds = DB::table('why_choose_us')->orderBy('id')->pluck('id')->values();
            foreach ($pillars as $idx => $pillar) {
                if (isset($existingIds[$idx])) {
                    DB::table('why_choose_us')->where('id', $existingIds[$idx])->update([
                        'title' => $pillar['title'],
                        'description' => $pillar['description'],
                        'icon' => $pillar['icon'],
                        'updated_at' => now(),
                    ]);
                } else {
                    DB::table('why_choose_us')->insert(array_merge($pillar, [
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]));
                }
            }
        }

        if (Schema::hasTable('services')) {
            $now = now();
            DB::table('services')->delete();
            DB::table('services')->insert([
                [
                    'title' => 'Custom Software Development',
                    'description' => 'Custom software development tailored to how your business actually operates — replacing manual processes and systems that no longer scale.',
                    'icon' => 'fas fa-laptop-code',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'title' => 'Web Application Development',
                    'description' => 'Web application and website development — fast, secure, and built to evolve as your business grows.',
                    'icon' => 'fas fa-globe',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'title' => 'Mobile App Development',
                    'description' => 'Reliable cross-platform and native mobile applications engineered for smooth customer experiences from launch to scale.',
                    'icon' => 'fas fa-mobile-alt',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'title' => 'AI & Automation Solutions',
                    'description' => 'Business automation and AI-powered workflows that eliminate repetitive manual work and give your team time back.',
                    'icon' => 'fas fa-robot',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'title' => 'SaaS & Digital Product Development',
                    'description' => 'Product development support for startups, from a first working MVP to production scale and ongoing iteration.',
                    'icon' => 'fas fa-rocket',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'title' => 'API Integration & Cloud Solutions',
                    'description' => 'System integration, third-party and payment APIs, and resilient cloud architecture connecting your entire operation.',
                    'icon' => 'fas fa-cloud',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            ]);
        }

        if (Schema::hasTable('seotools')) {
            DB::table('seotools')->update([
                'meta_keys' => 'SafeDev Technologies, custom software development, web application development, mobile app development, AI automation solutions, SaaS development, API integration, cloud solutions, Dhaka Bangladesh',
                'meta_description' => 'SafeDev Technologies is a software development company based in Dhaka, Bangladesh. Focus on growth. Leave technology to us.',
            ]);
        }

        if (Schema::hasTable('social_links')) {
            DB::table('social_links')
                ->where('link', 'like', '%surokkhait%')
                ->update(['link' => '#']);
        }
    }

    public function down(): void
    {
        // Non-destructive content update.
    }
};
