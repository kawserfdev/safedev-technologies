<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('product_orders')) {
            return;
        }

        Schema::table('product_orders', function (Blueprint $table) {
            if (! Schema::hasColumn('product_orders', 'product_snapshot')) {
                $table->json('product_snapshot')->nullable()->after('product_id');
            }
        });

        Schema::table('product_orders', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
        });

        Schema::table('product_orders', function (Blueprint $table) {
            $table->unsignedBigInteger('product_id')->nullable()->change();
        });

        Schema::table('product_orders', function (Blueprint $table) {
            $table->foreign('product_id')
                ->references('id')
                ->on('products')
                ->nullOnDelete();
        });

        // Backfill snapshots for existing orders while products still exist.
        $orders = DB::table('product_orders')->whereNotNull('product_id')->get(['id', 'product_id']);
        foreach ($orders as $order) {
            $product = DB::table('products')->where('id', $order->product_id)->first();
            if (! $product) {
                continue;
            }

            $snapshot = [
                'name' => $product->name,
                'photo' => $product->photo,
                'is_digital' => (bool) ($product->is_digital ?? false),
                'google_drive_file_id' => $product->google_drive_file_id ?? null,
                'google_drive_folder_id' => $product->google_drive_folder_id ?? null,
                'drive_folder_access_enabled' => (bool) ($product->drive_folder_access_enabled ?? false),
                'digital_file_name' => $product->digital_file_name ?? null,
                'download_limit' => (int) ($product->download_limit ?? 3),
                'tutorials' => json_decode($product->tutorials ?? '[]', true) ?: [],
            ];

            DB::table('product_orders')->where('id', $order->id)->update([
                'product_snapshot' => json_encode($snapshot, JSON_UNESCAPED_UNICODE),
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('product_orders', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
        });

        // Cannot easily restore NOT NULL if nulls exist; leave nullable on down.
        Schema::table('product_orders', function (Blueprint $table) {
            $table->foreign('product_id')
                ->references('id')
                ->on('products')
                ->restrictOnDelete();
        });

        Schema::table('product_orders', function (Blueprint $table) {
            if (Schema::hasColumn('product_orders', 'product_snapshot')) {
                $table->dropColumn('product_snapshot');
            }
        });
    }
};
