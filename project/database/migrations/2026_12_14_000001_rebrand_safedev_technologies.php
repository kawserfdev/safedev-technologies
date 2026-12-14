<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('generalsettings')) {
            $updates = [];
            $columns = [
                'title' => 'safedev-technologies',
                'logo' => 'safedev-logo.png',
                'footer_logo' => 'safedev-logo.png',
                'favicon' => 'safedev-favicon.png',
                'theme_color' => '#fec418',
                'footer_color' => '#121212',
                'copyright_color' => '#1e1e1e',
            ];

            foreach ($columns as $column => $value) {
                if (Schema::hasColumn('generalsettings', $column)) {
                    $updates[$column] = $value;
                }
            }

            if ($updates !== []) {
                DB::table('generalsettings')->update($updates);
            }
        }

        if (Schema::hasTable('frontend_theme_settings')) {
            DB::table('frontend_theme_settings')->where('id', 1)->update([
                'settings' => null,
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        // Non-destructive branding sync; previous DB values are not stored.
    }
};
