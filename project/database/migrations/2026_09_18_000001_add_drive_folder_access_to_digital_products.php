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
            $table->string('google_drive_folder_id', 255)->nullable()->after('google_drive_file_id');
            $table->boolean('drive_folder_access_enabled')->default(false)->after('google_drive_folder_id');
        });

        Schema::table('product_orders', function (Blueprint $table) {
            $table->timestamp('drive_access_granted_at')->nullable()->after('paid_at');
            $table->string('drive_access_email', 255)->nullable()->after('drive_access_granted_at');
            $table->string('drive_permission_id', 64)->nullable()->after('drive_access_email');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['google_drive_folder_id', 'drive_folder_access_enabled']);
        });

        Schema::table('product_orders', function (Blueprint $table) {
            $table->dropColumn(['drive_access_granted_at', 'drive_access_email', 'drive_permission_id']);
        });
    }
};
