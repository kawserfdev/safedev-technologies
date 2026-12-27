<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('admins')) {
            return;
        }

        if (! Schema::hasColumn('blogs', 'admin_id')) {
            Schema::table('blogs', function (Blueprint $table) {
                $table->unsignedBigInteger('admin_id')->nullable()->after('id')->index();
            });
        }

        $admin = DB::table('admins')->orderBy('id')->first(['id', 'name']);
        if ($admin) {
            DB::table('blogs')->whereNull('admin_id')->update([
                'admin_id' => $admin->id,
                'author' => $admin->name,
                'author_photo' => null,
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            $table->dropColumn('admin_id');
        });
    }
};
