<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('pay_merchants')) {
            Schema::create('pay_merchants', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->unique();
                $table->string('business_name');
                $table->string('website_url')->nullable();
                $table->string('support_phone', 32)->nullable();
                $table->string('webhook_url')->nullable();
                $table->string('api_key', 64)->unique();
                $table->text('api_secret');
                $table->string('payment_mode', 16)->default('manual');
                $table->string('status', 16)->default('active');
                $table->string('plan', 16)->nullable();
                $table->timestamp('subscription_expires_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('pay_methods')) {
            Schema::create('pay_methods', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('merchant_id')->nullable()->index();
                $table->string('method', 32);
                $table->boolean('enabled')->default(true);
                $table->text('config')->nullable();
                $table->timestamps();
                $table->index(['merchant_id', 'method']);
            });
        }

        if (! Schema::hasTable('pay_subscription_orders')) {
            Schema::create('pay_subscription_orders', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('merchant_id')->index();
                $table->unsignedBigInteger('user_id')->index();
                $table->string('plan', 16);
                $table->decimal('amount', 12, 2);
                $table->string('invoice_id')->nullable()->index();
                $table->string('status', 16)->default('pending');
                $table->timestamp('paid_at')->nullable();
                $table->timestamps();
            });
        }

        Schema::table('payment_transactions', function (Blueprint $table) {
            if (! Schema::hasColumn('payment_transactions', 'merchant_id')) {
                $table->unsignedBigInteger('merchant_id')->nullable()->index()->after('id');
            }
        });

        Schema::table('payment_sms_logs', function (Blueprint $table) {
            if (! Schema::hasColumn('payment_sms_logs', 'merchant_id')) {
                $table->unsignedBigInteger('merchant_id')->nullable()->index()->after('id');
            }
        });

        if (Schema::hasTable('generalsettings')) {
            Schema::table('generalsettings', function (Blueprint $table) {
                if (! Schema::hasColumn('generalsettings', 'spay_price_monthly')) {
                $table->decimal('spay_price_monthly', 10, 2)->default(200);
                $table->decimal('spay_price_semiannual', 10, 2)->default(1100);
                    $table->decimal('spay_price_yearly', 10, 2)->default(2000);
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pay_subscription_orders');
        Schema::dropIfExists('pay_methods');
        Schema::dropIfExists('pay_merchants');

        Schema::table('payment_transactions', function (Blueprint $table) {
            if (Schema::hasColumn('payment_transactions', 'merchant_id')) {
                $table->dropColumn('merchant_id');
            }
        });
        Schema::table('payment_sms_logs', function (Blueprint $table) {
            if (Schema::hasColumn('payment_sms_logs', 'merchant_id')) {
                $table->dropColumn('merchant_id');
            }
        });
        Schema::table('generalsettings', function (Blueprint $table) {
            if (Schema::hasColumn('generalsettings', 'spay_price_monthly')) {
                $table->dropColumn(['spay_price_monthly', 'spay_price_semiannual', 'spay_price_yearly']);
            }
        });
    }
};
