<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('pay_merchants')) {
            return;
        }

        Schema::table('pay_merchants', function (Blueprint $table) {
            if (! Schema::hasColumn('pay_merchants', 'logo')) {
                $table->string('logo')->nullable()->after('business_name');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pay_merchants', function (Blueprint $table) {
            if (Schema::hasColumn('pay_merchants', 'logo')) {
                $table->dropColumn('logo');
            }
        });
    }
};
