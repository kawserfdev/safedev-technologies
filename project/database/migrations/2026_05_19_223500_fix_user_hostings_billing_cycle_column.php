<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * billing_cycle ENUM এ '2 Years' / '3 Years' সেভ হলে Data truncated হয়।
     */
    public function up(): void
    {
        if (!Schema::hasTable('user_hostings')) {
            return;
        }

        if (Schema::hasColumn('user_hostings', 'billing_cycle')) {
            $this->toVarchar('user_hostings', 'billing_cycle', 'Yearly');
        }

        if (!Schema::hasColumn('user_hostings', 'billing_years')) {
            Schema::table('user_hostings', function ($table) {
                $table->unsignedTinyInteger('billing_years')->default(1)->after('billing_cycle');
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('user_hostings')) {
            return;
        }

        if (Schema::hasColumn('user_hostings', 'billing_years')) {
            Schema::table('user_hostings', function ($table) {
                $table->dropColumn('billing_years');
            });
        }

        if (Schema::hasColumn('user_hostings', 'billing_cycle')) {
            if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE user_hostings MODIFY COLUMN billing_cycle ENUM('Monthly','Yearly') NOT NULL DEFAULT 'Yearly'");
        }
        }
    }

    /** MySQL: MODIFY COLUMN; PostgreSQL: ALTER COLUMN TYPE (enum check constraint থাকলে আগে সরানো হয়)। */
    private function toVarchar(string $table, string $column, string $default): void
    {
        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE {$table} MODIFY COLUMN {$column} VARCHAR(50) NOT NULL DEFAULT '{$default}'");
            return;
        }
        if (DB::connection()->getDriverName() === 'pgsql') {
            $constraints = DB::select(
                "SELECT conname FROM pg_constraint WHERE conrelid = ?::regclass AND contype = 'c' AND pg_get_constraintdef(oid) LIKE ?",
                [$table, '%"' . $column . '"%']
            );
            foreach ($constraints as $c) {
                DB::statement('ALTER TABLE "' . $table . '" DROP CONSTRAINT IF EXISTS "' . $c->conname . '"');
            }
            DB::statement('ALTER TABLE "' . $table . '" ALTER COLUMN "' . $column . '" TYPE VARCHAR(50) USING "' . $column . '"::text');
            DB::statement('ALTER TABLE "' . $table . '" ALTER COLUMN "' . $column . '" SET DEFAULT ' . DB::connection()->getPdo()->quote($default));
            DB::statement('ALTER TABLE "' . $table . '" ALTER COLUMN "' . $column . '" SET NOT NULL');
        }
    }
};
