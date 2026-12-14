<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('course_enrollments')) {
            Schema::create('course_enrollments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('course_id')->constrained()->cascadeOnDelete();
                $table->unsignedBigInteger('user_id')->index();
                $table->string('invoice_id')->nullable()->index();
                $table->decimal('amount', 12, 2)->default(0);
                $table->string('status', 20)->default('pending');
                $table->timestamp('enrolled_at')->nullable();
                $table->unsignedTinyInteger('progress_percent')->default(0);
                $table->unsignedBigInteger('last_lesson_id')->nullable()->index();
                $table->timestamp('last_accessed_at')->nullable();
                $table->timestamps();

                $table->index(['user_id', 'status']);
            });
        }

        if (!Schema::hasTable('course_lesson_progress')) {
            Schema::create('course_lesson_progress', function (Blueprint $table) {
                $table->id();
                $table->foreignId('enrollment_id')->constrained('course_enrollments')->cascadeOnDelete();
                $table->foreignId('lesson_id')->constrained('course_lessons')->cascadeOnDelete();
                $table->unsignedBigInteger('user_id')->index();
                $table->timestamp('completed_at')->nullable();
                $table->timestamps();

                $table->unique(['enrollment_id', 'lesson_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('course_lesson_progress');
        Schema::dropIfExists('course_enrollments');
    }
};
