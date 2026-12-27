<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('testimonials')) {
            $rows = DB::table('testimonials')->get();
            foreach ($rows as $row) {
                $msg = (string) $row->message;
                $msg = str_ireplace(
                    ['Creative Design', 'Surokkha iT!.', 'Surokkha iT!', 'Surokkha iT', 'Surokkha IT', 'surokkhait'],
                    ['SafeDev Technologies', 'SafeDev Technologies.', 'SafeDev Technologies', 'SafeDev Technologies', 'SafeDev Technologies', 'SafeDev Technologies'],
                    $msg
                );
                if ($msg !== $row->message) {
                    DB::table('testimonials')->where('id', $row->id)->update([
                        'message' => $msg,
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        if (Schema::hasTable('brands')) {
            DB::table('brands')
                ->where('name', 'like', '%Creative Design%')
                ->orWhere('url', 'like', '%creativedesign%')
                ->delete();

            DB::table('brands')
                ->where('name', 'like', '%Surokkha%')
                ->orWhere('url', 'like', '%surokkha%')
                ->delete();
        }
    }

    public function down(): void
    {
        // Non-destructive brand cleanup.
    }
};
