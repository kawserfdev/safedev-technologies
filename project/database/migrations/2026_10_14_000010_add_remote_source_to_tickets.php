<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('tickets')) {
            return;
        }

        Schema::table('tickets', function (Blueprint $table) {
            if (! Schema::hasColumn('tickets', 'source')) {
                $table->string('source', 20)->default('web')->after('priority');
            }
            if (! Schema::hasColumn('tickets', 'license_id')) {
                $table->unsignedBigInteger('license_id')->nullable()->after('source')->index();
            }
            if (! Schema::hasColumn('tickets', 'remote_domain')) {
                $table->string('remote_domain', 191)->nullable()->after('license_id')->index();
            }
            if (! Schema::hasColumn('tickets', 'remote_url')) {
                $table->string('remote_url', 255)->nullable()->after('remote_domain');
            }
            if (! Schema::hasColumn('tickets', 'contact_name')) {
                $table->string('contact_name', 120)->nullable()->after('remote_url');
            }
            if (! Schema::hasColumn('tickets', 'contact_email')) {
                $table->string('contact_email', 191)->nullable()->after('contact_name');
            }
            if (! Schema::hasColumn('tickets', 'client_ip')) {
                $table->string('client_ip', 45)->nullable()->after('contact_email');
            }
        });

        Schema::table('ticket_replies', function (Blueprint $table) {
            if (! Schema::hasColumn('ticket_replies', 'author_name')) {
                $table->string('author_name', 120)->nullable()->after('admin_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            foreach (['source', 'license_id', 'remote_domain', 'remote_url', 'contact_name', 'contact_email', 'client_ip'] as $column) {
                if (Schema::hasColumn('tickets', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
        Schema::table('ticket_replies', function (Blueprint $table) {
            if (Schema::hasColumn('ticket_replies', 'author_name')) {
                $table->dropColumn('author_name');
            }
        });
    }
};
