<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Drop DB leftovers for removed products:
 * Surokkha Pay merchants, WebView builder, Domain/Hosting,
 * Stolen log, Script updates, Facebook chatbot, SMS reseller.
 *
 * Keep: licenses / license_renewal_orders, platform CreativePay
 * (payment_transactions, payment_sms_logs), digital products.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Detach platform payment rows from merchant product before drop.
        if (Schema::hasTable('payment_transactions') && Schema::hasColumn('payment_transactions', 'merchant_id')) {
            DB::table('payment_transactions')->whereNotNull('merchant_id')->update(['merchant_id' => null]);
        }
        if (Schema::hasTable('payment_sms_logs') && Schema::hasColumn('payment_sms_logs', 'merchant_id')) {
            DB::table('payment_sms_logs')->whereNotNull('merchant_id')->update(['merchant_id' => null]);
        }

        $tables = [
            // Facebook Chatbot
            'chatbot_conversation_states',
            'comment_automations',
            'bot_replies',
            'bot_flows',
            'user_chatbot_products',
            'facebook_pages',
            'facebook_app_settings',
            'chatbot_packages',
            'gemini_settings',

            // Domain & Hosting
            'domain_renewal_orders',
            'user_domains',
            'domain_extensions',
            'hosting_renewal_orders',
            'user_hostings',
            'hosting_plans',
            'hosting_servers',

            // WebView App Builder
            'webview_apps',

            // Stolen log / script updates
            'unauthorized_logs',
            'stolen_domains',
            'script_updates',

            // SMS reseller
            'sms_histories',

            // Surokkha Pay merchant product (not platform CreativePay)
            'pay_app_devices',
            'pay_subscription_orders',
            'pay_methods',
            'pay_merchants',
        ];

        if (DB::connection()->getDriverName() === 'pgsql') {
            foreach ($tables as $table) {
                DB::statement('DROP TABLE IF EXISTS "' . $table . '" CASCADE');
            }
        } else {
            // Disable FK checks while dropping (MariaDB / MySQL).
            DB::statement('SET FOREIGN_KEY_CHECKS=0');
            foreach ($tables as $table) {
                Schema::dropIfExists($table);
            }
            DB::statement('SET FOREIGN_KEY_CHECKS=1');
        }

        // generalsettings columns for removed features
        if (Schema::hasTable('generalsettings')) {
            $gsDrop = array_values(array_filter([
                'webview_app_build_price',
                'webview_build_driver',
                'webview_github_callback_secret',
                'webview_github_ref',
                'webview_github_repo',
                'webview_github_token',
                'webview_github_workflow',
                'webview_template_path',
                'spay_price_monthly',
                'spay_price_semiannual',
                'spay_price_yearly',
                'license_generation_price',
            ], fn (string $col) => Schema::hasColumn('generalsettings', $col)));

            if ($gsDrop !== []) {
                Schema::table('generalsettings', function (Blueprint $table) use ($gsDrop) {
                    $table->dropColumn($gsDrop);
                });
            }
        }

        // users columns for SMS reseller / chatbot / free license UI
        if (Schema::hasTable('users')) {
            $userDrop = array_values(array_filter([
                'non_masking_rate',
                'masking_rate',
                'active_plan',
                'plan_expiry',
                'connected_pages_limit',
                'monthly_message_limit',
                'messages_sent_this_month',
                'free_license_generation',
                'api_status',
                'allowed_domain',
            ], fn (string $col) => Schema::hasColumn('users', $col)));

            if ($userDrop !== []) {
                Schema::table('users', function (Blueprint $table) use ($userDrop) {
                    $table->dropColumn($userDrop);
                });
            }
        }

        // Optional merchant_id on platform SMS logs (no longer used)
        if (Schema::hasTable('payment_sms_logs') && Schema::hasColumn('payment_sms_logs', 'merchant_id')) {
            Schema::table('payment_sms_logs', function (Blueprint $table) {
                $table->dropColumn('merchant_id');
            });
        }
    }

    public function down(): void
    {
        // Intentionally empty — removed feature data is not restored.
    }
};
