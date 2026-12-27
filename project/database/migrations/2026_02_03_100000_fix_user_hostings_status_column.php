<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * user_hostings.status এ 'Expired' সেট করতে গিয়ে Data truncated এরর হয়
     * যদি কলাম ENUM হয় এবং 'Expired' না থাকে। কলামকে VARCHAR(50) করলে সব স্ট্যাটাস কাজ করবে।
     */
    public function up(): void
    {
        if (!Schema::hasTable('user_hostings') || !Schema::hasColumn('user_hostings', 'status')) {
            return;
        }

        $this->toVarchar('user_hostings', 'status', 'Active');
    }

    public function down(): void
    {
        if (!Schema::hasTable('user_hostings') || !Schema::hasColumn('user_hostings', 'status')) {
            return;
        }

        // Revert to ENUM with common values (existing data must be one of these)
        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE user_hostings MODIFY COLUMN status ENUM('Active','Pending','Suspended','Expired') NOT NULL DEFAULT 'Active'");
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
