<?php

namespace App\Services;

use App\Models\Admin;
use App\Models\Brand;
use App\Models\Consultancy;
use App\Models\Contact;
use App\Models\Counter;
use App\Models\Customer;
use App\Models\License;
use App\Models\LicenseRenewalOrder;
use App\Models\LiveChatConversation;
use App\Models\PaymentTransaction;
use App\Models\Portfolio;
use App\Models\PricingPlan;
use App\Models\Product;
use App\Models\Service;
use App\Models\SocialLink;
use App\Models\Team;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\WhyChooseUs;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

class CreativePayAppDashboardService
{
    /** @var array<string, array{type: string, target: string}> */
    private const NATIVE_ACTIONS = [
        'admin.consultancy.index' => ['type' => 'module', 'target' => 'consultancy'],
        'admin.contact.index'     => ['type' => 'module', 'target' => 'contacts'],
        'admin.tickets.index'     => ['type' => 'module', 'target' => 'tickets'],
        'admin.live-chat.index'   => ['type' => 'module', 'target' => 'live_chat'],
        'admin.payments.index'    => ['type' => 'screen', 'target' => 'invoices'],
        'admin.payments.sms-logs' => ['type' => 'screen', 'target' => 'sms_logs'],
    ];

    public function build(Admin $admin): array
    {
        $isSuper = (int) $admin->role_id === 1;
        $stats = $this->gatherStats();
        return [
            'is_super' => $isSuper,
            'overview' => $this->buildOverview($stats),
            'counts'   => $this->menuCounts($stats),
        ];
    }

    public function gatherStats(): array
    {
        return [
            'products'                 => Product::count(),
            'services'                 => Service::count(),
            'portfolios'               => Portfolio::count(),
            'team'                     => Team::count(),
            'customers'                => Customer::count(),
            'brands'                   => Brand::count(),
            'testimonials'             => Testimonial::count(),
            'why_choose'               => WhyChooseUs::count(),
            'pricing'                  => PricingPlan::count(),
            'counters'                 => Counter::count(),
            'social_links'             => SocialLink::count(),
            'licenses'                 => License::count(),
            'expired_licenses'         => License::where('expiry_date', '<', now())->count(),
            'contacts'                 => Contact::count(),
            'consultancy'              => Consultancy::count(),
            'total_users'              => User::count(),
            'new_users_30'             => User::where('created_at', '>=', now()->subDays(30))->count(),
            'total_admins'             => Admin::count(),
            'pending_tickets'          => Schema::hasTable('tickets')
                ? (int) DB::table('tickets')->where('status', 'pending')->count()
                : 0,
            'pending_payments'         => PaymentTransaction::platform()->where('status', 'pending')->count(),
            'paid_payments'            => PaymentTransaction::platform()->where('status', 'completed')->count(),
            'pending_license_renewals' => LicenseRenewalOrder::where('status', 'pending')->count(),
            'live_chat_open'           => Schema::hasTable('live_chat_conversations')
                ? (int) LiveChatConversation::where('status', 'open')->count()
                : 0,
            'live_chat_unread'         => Schema::hasTable('live_chat_conversations')
                ? (int) LiveChatConversation::sum('admin_unread')
                : 0,
            'subscriptions'            => License::subscriptions()->count(),
            'subscriptions_due'        => License::subscriptionDue()->count(),
            'remote_tickets_open'      => Schema::hasColumn('tickets', 'source')
                ? (int) DB::table('tickets')->where('source', 'remote')->where('status', '!=', 'closed')->count()
                : 0,
        ];
    }

    private function buildOverview(array $s): array
    {
        return [
            ['key' => 'pending_payments', 'label' => 'Pending Payments', 'value' => $s['pending_payments'], 'tone' => 'warning'],
            ['key' => 'paid_payments', 'label' => 'Paid Payments', 'value' => $s['paid_payments'], 'tone' => 'success'],
            ['key' => 'total_users', 'label' => 'Total Users', 'value' => $s['total_users'], 'tone' => 'primary'],
            ['key' => 'pending_actions', 'label' => 'Pending Actions', 'value' => collect($s)->only([
                'pending_tickets', 'pending_payments', 'pending_license_renewals', 'expired_licenses',
            ])->sum(), 'tone' => 'danger'],
            ['key' => 'subscriptions_due', 'label' => 'Subscriptions Due', 'value' => $s['subscriptions_due'], 'tone' => 'warning'],
        ];
    }

    private function menuCounts(array $s): array
    {
        return [
            'consultancy'         => $s['consultancy'],
            'consultancy_pending' => Consultancy::where('status', 0)->count(),
            'contacts'            => $s['contacts'],
            'contacts_unread'     => Contact::where('status', 0)->count(),
            'tickets'             => Schema::hasTable('tickets') ? (int) DB::table('tickets')->count() : 0,
            'live_chat'           => Schema::hasTable('live_chat_conversations')
                ? (int) LiveChatConversation::count()
                : 0,
            'live_chat_unread'    => $s['live_chat_unread'],
            'licenses'            => $s['licenses'],
            'pending_payments'    => $s['pending_payments'],
            'paid_payments'       => $s['paid_payments'],
            'subscriptions'       => $s['subscriptions'],
            'subscriptions_due'   => $s['subscriptions_due'],
            'remote_tickets_open' => $s['remote_tickets_open'],
        ];
    }

    private function buildQuickLinks(bool $isSuper, array $s): array
    {
        $links = [];

        $add = function (
            string $route,
            string $title,
            string $group,
            ?string $meta = null,
            $badge = null,
            string $badgeType = 'warning'
        ) use (&$links) {
            if (!Route::has($route)) {
                return;
            }
            $links[] = compact('route', 'title', 'group', 'meta', 'badge', 'badgeType');
        };

        if ($isSuper) {
            $add('admin.pos.index', 'POS - New Sale', 'Finance & POS', 'Create a new sale');
            $add('admin.customer.index', 'Customers', 'Finance & POS', number_format($s['customers']) . ' total');
            $add('admin.expense.index', 'Daily Expenses', 'Finance & POS', 'Track daily costs');
            $add('admin.report.fund', 'Fund Statement', 'Finance & POS', 'Income & expense report');
            $add('admin.products.index', 'All Products', 'Product Management', number_format($s['products']) . ' products');
            $add('admin.products.create', 'Add New Product', 'Product Management', 'Upload a new product');
            $add('admin.product-orders.index', 'Product Orders', 'Product Management', 'Manage product orders');
            $add('admin.service.index', 'All Services', 'Our Services', number_format($s['services']) . ' items');
            $add('admin.service.create', 'Add New Service', 'Our Services');
            $add('admin.portfolio-category.index', 'Portfolio Categories', 'Portfolio');
            $add('admin.portfolio.index', 'All Projects', 'Portfolio', number_format($s['portfolios']) . ' projects');
            $add('admin.portfolio.create', 'Add New Project', 'Portfolio');
            $add('admin.team.index', 'All Members', 'Team', number_format($s['team']) . ' members');
            $add('admin.team.create', 'Add New Member', 'Team');
            $add('admin.tickets.index', 'Support Tickets', 'Support', null, $s['pending_tickets'] ?: null, 'danger');
            $add('admin.live-chat.index', 'Live Chat', 'Support', null, $s['live_chat_unread'] ?: null, 'danger');
            $add('admin.consultancy.index', 'Free Consultancy', 'Support', number_format($s['consultancy']) . ' requests');
            $add('admin.contact.index', 'Contact Messages', 'Support', number_format($s['contacts']) . ' messages');
            $add('admin.payments.index', 'Payments', 'Payments', null, $s['pending_payments'] ?: null, 'warning');
            $add('admin.payments.app-qr', 'App QR Login', 'Payments');
            $add('admin.payments.sms-logs', 'Payment SMS Logs', 'Payments');
            $add('admin.inqord-home.edit', 'Homepage Design', 'Frontend Setup');
            $add('admin.about.edit', 'Edit About Section', 'Frontend Setup');
            $add('admin.counter.index', 'Counter Section', 'Frontend Setup', number_format($s['counters']) . ' counters');
            $add('admin.pricing.index', 'All Pricing Plans', 'Frontend Setup', number_format($s['pricing']) . ' plans');
            $add('social.link.index', 'Social Settings', 'Frontend Setup', number_format($s['social_links']) . ' links');
            $add('admin.staff.create', 'Add New User', 'User Management');
            $add('admin.staff.index', 'All Users List', 'User Management');
            $add('admin.role.index', 'Roles & Permissions', 'User Management');
            $add('admin.administator.index', 'Administrators', 'User Management');
            $add('admin.language.index', 'Language', 'Settings');
            $add('admin.admin_language.index', 'Admin Language', 'Settings');
            $add('admin.generalsettings.websiteContent', 'Website Settings', 'Settings');
            $add('admin.generalsettings.logo', 'Logo', 'Settings');
            $add('admin.languagelogo.index', 'Language Base Logo', 'Settings');
            $add('admin.generalsettings.favicon', 'Favicon', 'Settings');
            $add('admin.email.config', 'Email Configurations', 'Settings');
            $add('seo.meta.keywords', 'Website Meta Keywords', 'Settings');
            $add('admin.profile', 'My Profile', 'Settings');
        } else {
            $add('admin.payments.index', 'Payments', 'Payments', null, $s['pending_payments'] ?: null, 'warning');
            $add('admin.tickets.index', 'Support Tickets', 'Support', null, $s['pending_tickets'] ?: null, 'danger');
            $add('admin.products.index', 'All Products', 'Product Management', number_format($s['products']) . ' products');
        }

        return $links;
    }

    private function toAppCard(array $link): array
    {
        $route = $link['route'];
        $native = self::NATIVE_ACTIONS[$route] ?? null;
        $webPath = $this->resolveWebPath($route);

        if ($native) {
            $actionType = $native['type'];
            $actionTarget = $native['target'];
        } else {
            $actionType = 'web';
            $actionTarget = ltrim($webPath, '/');
        }

        return [
            'id'            => $route,
            'title'         => $link['title'],
            'meta'          => $link['meta'] ?? '',
            'group'         => $link['group'],
            'badge'         => $link['badge'] ? (int) $link['badge'] : 0,
            'badge_type'    => $link['badgeType'] ?? 'warning',
            'action_type'   => $actionType,
            'action_target' => $actionTarget,
            'web_path'      => ltrim($webPath, '/'),
        ];
    }

    private function resolveWebPath(string $routeName): string
    {
        if ($this->isFraudRelated($routeName) || !Route::has($routeName)) {
            return '/admin/dashboard';
        }

        try {
            return route($routeName, [], false);
        } catch (\Throwable) {
            return '/admin/dashboard';
        }
    }

    private function isFraudRelated(string $value): bool
    {
        $needle = strtolower($value);

        return str_contains($needle, 'fraud');
    }
}
