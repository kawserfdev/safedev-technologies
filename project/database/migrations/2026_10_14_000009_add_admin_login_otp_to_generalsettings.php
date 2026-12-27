<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('generalsettings')) {
            return;
        }

        if (! Schema::hasColumn('generalsettings', 'admin_login_otp')) {
            Schema::table('generalsettings', function (Blueprint $table) {
                $table->boolean('admin_login_otp')->default(false);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('generalsettings', 'admin_login_otp')) {
            Schema::table('generalsettings', function (Blueprint $table) {
                $table->dropColumn('admin_login_otp');
            });
        }
    }
};
