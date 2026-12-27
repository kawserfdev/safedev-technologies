<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const COLUMNS = ['payment_bkash_enabled', 'payment_nagad_enabled', 'payment_rocket_enabled'];

    public function up(): void
    {
        if (!Schema::hasTable('generalsettings')) {
            return;
        }

        Schema::table('generalsettings', function (Blueprint $table) {
            foreach (self::COLUMNS as $column) {
                if (! Schema::hasColumn('generalsettings', $column)) {
                    $table->boolean($column)->default(true);
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('generalsettings', function (Blueprint $table) {
            foreach (self::COLUMNS as $column) {
                if (Schema::hasColumn('generalsettings', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
