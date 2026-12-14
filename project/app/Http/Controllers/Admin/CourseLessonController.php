<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseLesson;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;

class CourseLessonController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth:admin', 'admin.otp']);
    }

    public function index(Course $course)
    {
        $lessons = $course->lessons()->orderBy('sort_order')->get();

        return view('admin.course.lessons.index', compact('course', 'lessons'));
    }

    public function create(Course $course)
    {
        return view('admin.course.lessons.create', compact('course'));
    }

    public function store(Request $request, Course $course)
    {
        $validated = $request->validate([
            'title'            => 'required|string|max:255',
            'content'          => 'nullable|string',
            'video_url'        => 'nullable|string|max:500',
            'duration_minutes' => 'nullable|integer|min:0',
            'sort_order'       => 'nullable|integer|min:0',
        ]);

        $validated['course_id'] = $course->id;
        $validated['slug'] = CourseLesson::uniqueSlug($course->id, $validated['title']);
        $validated['is_preview'] = $request->has('is_preview');
        $validated['status'] = $request->has('status');
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? ($course->lessons()->max('sort_order') + 1));
        $validated['duration_minutes'] = (int) ($validated['duration_minutes'] ?? 0);

        CourseLesson::create($validated);

        Toastr::success('লেসন যোগ হয়েছে!', 'Success');

        return redirect()->route('admin.courses.lessons.index', $course);
    }

    public function edit(Course $course, CourseLesson $lesson)
    {
        if ((int) $lesson->course_id !== (int) $course->id) {
            abort(404);
        }

        return view('admin.course.lessons.edit', compact('course', 'lesson'));
    }

    public function update(Request $request, Course $course, CourseLesson $lesson)
    {
        if ((int) $lesson->course_id !== (int) $course->id) {
            abort(404);
        }

        $validated = $request->validate([
            'title'            => 'required|string|max:255',
            'content'          => 'nullable|string',
            'video_url'        => 'nullable|string|max:500',
            'duration_minutes' => 'nullable|integer|min:0',
            'sort_order'       => 'nullable|integer|min:0',
        ]);

        if ($validated['title'] !== $lesson->title) {
            $validated['slug'] = CourseLesson::uniqueSlug($course->id, $validated['title'], $lesson->id);
        }

        $validated['is_preview'] = $request->has('is_preview');
        $validated['status'] = $request->has('status');
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? $lesson->sort_order);
        $validated['duration_minutes'] = (int) ($validated['duration_minutes'] ?? 0);

        $lesson->update($validated);

        Toastr::success('লেসন আপডেট হয়েছে!', 'Success');

        return redirect()->route('admin.courses.lessons.index', $course);
    }

    public function destroy(Course $course, CourseLesson $lesson)
    {
        if ((int) $lesson->course_id !== (int) $course->id) {
            abort(404);
        }

        $lesson->delete();
        Toastr::success('লেসন ডিলিট হয়েছে!', 'Success');

        return redirect()->route('admin.courses.lessons.index', $course);
    }
}
