<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourseEnrollment extends Model
{
    protected $fillable = [
        'course_id',
        'user_id',
        'invoice_id',
        'amount',
        'status',
        'enrolled_at',
        'progress_percent',
        'last_lesson_id',
        'last_accessed_at',
    ];

    protected $casts = [
        'amount'           => 'decimal:2',
        'enrolled_at'      => 'datetime',
        'last_accessed_at' => 'datetime',
        'progress_percent' => 'integer',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function lastLesson(): BelongsTo
    {
        return $this->belongsTo(CourseLesson::class, 'last_lesson_id');
    }

    public function lessonProgress(): HasMany
    {
        return $this->hasMany(CourseLessonProgress::class, 'enrollment_id');
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function isActive(): bool
    {
        return $this->isPaid();
    }

    public function completedLessonIds(): array
    {
        return $this->lessonProgress()
            ->whereNotNull('completed_at')
            ->pluck('lesson_id')
            ->all();
    }

    public function recalculateProgress(): void
    {
        $total = $this->course?->activeLessons()->count() ?? 0;
        if ($total === 0) {
            $this->update(['progress_percent' => 0]);
            return;
        }

        $done = $this->lessonProgress()->whereNotNull('completed_at')->count();
        $percent = (int) min(100, round(($done / $total) * 100));

        $this->update(['progress_percent' => $percent]);
    }
}
