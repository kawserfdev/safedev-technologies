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
            if (!Schema::hasColumn('products', 'subscription_ns1')) {
                $table->string('subscription_ns1')->nullable()->after('price_yearly');
            }
            if (!Schema::hasColumn('products', 'subscription_ns2')) {
                $table->string('subscription_ns2')->nullable()->after('subscription_ns1');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            foreach (['subscription_ns1', 'subscription_ns2'] as $column) {
                if (Schema::hasColumn('products', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
