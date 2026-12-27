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
            if (!Schema::hasColumn('products', 'setup_fee')) {
                $table->decimal('setup_fee', 10, 2)->default(2200)->after('price_yearly');
            }
        });

        Schema::table('product_orders', function (Blueprint $table) {
            if (!Schema::hasColumn('product_orders', 'setup_fee')) {
                $table->decimal('setup_fee', 10, 2)->default(0)->after('amount');
            }
        });

        Schema::table('licenses', function (Blueprint $table) {
            if (!Schema::hasColumn('licenses', 'setup_fee')) {
                $table->decimal('setup_fee', 10, 2)->default(0)->after('renewal_price');
            }
            if (!Schema::hasColumn('licenses', 'setup_fee_due_at')) {
                $table->timestamp('setup_fee_due_at')->nullable()->after('setup_fee');
            }
        });

        Schema::table('license_renewal_orders', function (Blueprint $table) {
            if (!Schema::hasColumn('license_renewal_orders', 'setup_fee')) {
                $table->decimal('setup_fee', 10, 2)->default(0)->after('amount');
            }
        });
    }

    public function down(): void
    {
        $drop = [
            'products'               => ['setup_fee'],
            'product_orders'         => ['setup_fee'],
            'licenses'               => ['setup_fee', 'setup_fee_due_at'],
            'license_renewal_orders' => ['setup_fee'],
        ];
        foreach ($drop as $tableName => $columns) {
            Schema::table($tableName, function (Blueprint $table) use ($tableName, $columns) {
                foreach ($columns as $column) {
                    if (Schema::hasColumn($tableName, $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
};
