<?php

namespace App\Services;

use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\CourseLesson;
use App\Models\CourseLessonProgress;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CourseEnrollmentService
{
    public function findActiveEnrollment(User $user, Course $course): ?CourseEnrollment
    {
        return CourseEnrollment::query()
            ->where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->where('status', 'paid')
            ->latest('id')
            ->first();
    }

    public function userHasAccess(User $user, Course $course): bool
    {
        return $this->findActiveEnrollment($user, $course) !== null;
    }

    public function createPendingEnrollment(Course $course, User $user): CourseEnrollment
    {
        $existing = CourseEnrollment::query()
            ->where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->where('status', 'paid')
            ->first();

        if ($existing) {
            return $existing;
        }

        CourseEnrollment::query()
            ->where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->where('status', 'pending')
            ->delete();

        return CourseEnrollment::create([
            'course_id' => $course->id,
            'user_id'   => $user->id,
            'amount'    => $course->price,
            'status'    => 'pending',
        ]);
    }

    public function markPaid(CourseEnrollment $enrollment, ?string $invoiceId): CourseEnrollment
    {
        return DB::transaction(function () use ($enrollment, $invoiceId) {
            $locked = CourseEnrollment::query()->lockForUpdate()->findOrFail($enrollment->id);

            if (!$locked->isPaid()) {
                $locked->update([
                    'status'      => 'paid',
                    'invoice_id'  => $invoiceId ?: $locked->invoice_id,
                    'enrolled_at' => now(),
                ]);
            }

            return $locked->fresh(['course']);
        });
    }

    public function enrollFree(Course $course, User $user): CourseEnrollment
    {
        $existing = $this->findActiveEnrollment($user, $course);
        if ($existing) {
            return $existing;
        }

        return CourseEnrollment::create([
            'course_id'   => $course->id,
            'user_id'     => $user->id,
            'amount'      => 0,
            'status'      => 'paid',
            'enrolled_at' => now(),
        ]);
    }

    public function markFailed(CourseEnrollment $enrollment): void
    {
        if ($enrollment->status === 'pending') {
            $enrollment->update(['status' => 'failed']);
        }
    }

    public function processWebhookMeta(array $meta, ?string $invoiceId, bool $isSuccess): ?CourseEnrollment
    {
        $enrollmentId = $meta['enrollment_id'] ?? null;
        if (!$enrollmentId) {
            return null;
        }

        $enrollment = CourseEnrollment::find($enrollmentId);
        if (!$enrollment) {
            return null;
        }

        if ($isSuccess) {
            return $this->markPaid($enrollment, $invoiceId);
        }

        $this->markFailed($enrollment);

        return $enrollment;
    }

    public function completeLesson(CourseEnrollment $enrollment, CourseLesson $lesson, User $user): CourseEnrollment
    {
        if ((int) $lesson->course_id !== (int) $enrollment->course_id) {
            abort(404);
        }

        CourseLessonProgress::updateOrCreate(
            [
                'enrollment_id' => $enrollment->id,
                'lesson_id'     => $lesson->id,
            ],
            [
                'user_id'      => $user->id,
                'completed_at' => now(),
            ]
        );

        $enrollment->update([
            'last_lesson_id'     => $lesson->id,
            'last_accessed_at'   => now(),
        ]);

        $enrollment->recalculateProgress();

        return $enrollment->fresh(['course']);
    }

    public function findByInvoice(string $invoiceId): ?CourseEnrollment
    {
        return CourseEnrollment::where('invoice_id', $invoiceId)->first();
    }
}
