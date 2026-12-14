<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseLesson;
use App\Services\CourseEnrollmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserCourseController extends Controller
{
    public function __construct(
        private readonly CourseEnrollmentService $enrollmentService
    ) {
        $this->middleware('auth');
    }

    public function index()
    {
        $enrollments = Auth::user()
            ->courseEnrollments()
            ->with(['course' => fn ($q) => $q->withCount('activeLessons')])
            ->where('status', 'paid')
            ->latest('enrolled_at')
            ->get();

        $pending = Auth::user()
            ->courseEnrollments()
            ->with('course')
            ->where('status', 'pending')
            ->latest()
            ->get();

        return view('user.courses.index', compact('enrollments', 'pending'));
    }

    public function learn(Course $course, ?CourseLesson $lesson = null)
    {
        $enrollment = $this->enrollmentService->findActiveEnrollment(Auth::user(), $course);
        if (!$enrollment) {
            return redirect()->route('frontend.courses.show', $course)
                ->with('error', 'এই কোর্সে access নেই। প্রথমে কিনুন বা enroll করুন।');
        }

        $lessons = $course->activeLessons()->get();
        if ($lessons->isEmpty()) {
            return redirect()->route('user.courses.index')
                ->with('warning', 'এই কোর্সে এখনো কোনো লেসন যোগ করা হয়নি।');
        }

        $completedIds = $enrollment->completedLessonIds();

        if (!$lesson) {
            $lesson = $lessons->firstWhere('id', $enrollment->last_lesson_id) ?? $lessons->first();
        } elseif ((int) $lesson->course_id !== (int) $course->id) {
            abort(404);
        }

        $enrollment->update(['last_accessed_at' => now(), 'last_lesson_id' => $lesson->id]);

        return view('user.courses.learn', compact('course', 'enrollment', 'lessons', 'lesson', 'completedIds'));
    }

    public function completeLesson(Request $request, Course $course, CourseLesson $lesson)
    {
        $enrollment = $this->enrollmentService->findActiveEnrollment(Auth::user(), $course);
        if (!$enrollment) {
            return back()->with('error', 'Access denied.');
        }

        $this->enrollmentService->completeLesson($enrollment, $lesson, Auth::user());

        $next = $course->activeLessons()
            ->where('sort_order', '>', $lesson->sort_order)
            ->orderBy('sort_order')
            ->first();

        if ($next) {
            return redirect()->route('user.courses.learn.lesson', [$course, $next])
                ->with('success', 'লেসন সম্পূর্ণ! পরের লেসনে যান।');
        }

        return redirect()->route('user.courses.learn', $course)
            ->with('success', 'অভিনন্দন! আপনি কোর্স সম্পূর্ণ করেছেন।');
    }
}
