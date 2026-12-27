<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('products')) {
            return;
        }

        Schema::table('products', function (Blueprint $table) {
            if (! Schema::hasColumn('products', 'subscription_enabled')) {
                $table->boolean('subscription_enabled')->default(false)->after('require_install_domain');
                $table->boolean('lifetime_enabled')->default(true)->after('subscription_enabled');
                $table->decimal('price_monthly', 12, 2)->nullable()->after('lifetime_enabled');
                $table->decimal('price_semiannual', 12, 2)->nullable()->after('price_monthly');
                $table->decimal('price_yearly', 12, 2)->nullable()->after('price_semiannual');
            }
        });

        Schema::table('licenses', function (Blueprint $table) {
            if (! Schema::hasColumn('licenses', 'billing_cycle')) {
                $table->unsignedBigInteger('product_id')->nullable()->after('user_id');
                $table->string('billing_cycle', 20)->nullable()->after('validity_years');
                $table->decimal('renewal_price', 12, 2)->nullable()->after('billing_cycle');
            }
        });

        Schema::table('product_orders', function (Blueprint $table) {
            if (! Schema::hasColumn('product_orders', 'billing_cycle')) {
                $table->string('billing_cycle', 20)->nullable()->after('install_domain');
            }
        });

        Schema::table('license_renewal_orders', function (Blueprint $table) {
            if (! Schema::hasColumn('license_renewal_orders', 'billing_cycle')) {
                $table->string('billing_cycle', 20)->nullable()->after('amount');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', fn (Blueprint $t) => $t->dropColumn(['subscription_enabled', 'lifetime_enabled', 'price_monthly', 'price_semiannual', 'price_yearly']));
        Schema::table('licenses', fn (Blueprint $t) => $t->dropColumn(['product_id', 'billing_cycle', 'renewal_price']));
        Schema::table('product_orders', fn (Blueprint $t) => $t->dropColumn('billing_cycle'));
        Schema::table('license_renewal_orders', fn (Blueprint $t) => $t->dropColumn('billing_cycle'));
    }
};
