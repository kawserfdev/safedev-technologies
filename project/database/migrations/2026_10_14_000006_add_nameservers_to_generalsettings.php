<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('generalsettings')) {
            return;
        }

        Schema::table('generalsettings', function (Blueprint $table) {
            if (!Schema::hasColumn('generalsettings', 'nameserver1')) {
                $table->string('nameserver1')->nullable();
            }
            if (!Schema::hasColumn('generalsettings', 'nameserver2')) {
                $table->string('nameserver2')->nullable();
            }
        });

        DB::table('generalsettings')->whereNull('nameserver1')->update(['nameserver1' => 'ns1.surokkhait.com']);
        DB::table('generalsettings')->whereNull('nameserver2')->update(['nameserver2' => 'ns2.surokkhait.com']);
    }

    public function down(): void
    {
        Schema::table('generalsettings', function (Blueprint $table) {
            foreach (['nameserver1', 'nameserver2'] as $column) {
                if (Schema::hasColumn('generalsettings', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
