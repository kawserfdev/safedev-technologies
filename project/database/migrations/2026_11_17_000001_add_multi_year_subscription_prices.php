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
            if (! Schema::hasColumn('products', 'price_2year')) {
                $table->decimal('price_2year', 12, 2)->nullable()->after('price_yearly');
            }
            if (! Schema::hasColumn('products', 'price_3year')) {
                $table->decimal('price_3year', 12, 2)->nullable()->after('price_2year');
            }
            if (! Schema::hasColumn('products', 'price_5year')) {
                $table->decimal('price_5year', 12, 2)->nullable()->after('price_3year');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            foreach (['price_2year', 'price_3year', 'price_5year'] as $col) {
                if (Schema::hasColumn('products', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
