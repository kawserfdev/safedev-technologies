<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth:admin', 'admin.otp']);
    }

    public function index()
    {
        $courses = Course::query()
            ->withCount('lessons')
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        return view('admin.course.index', compact('courses'));
    }

    public function create()
    {
        return view('admin.course.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'            => 'required|string|max:255',
            'description'      => 'nullable|string',
            'price'            => 'required|numeric|min:0',
            'sort_order'       => 'nullable|integer|min:0',
            'thumbnail'        => 'nullable|image|mimes:jpeg,png,jpg,webp',
            'library_thumbnail'=> 'nullable|string|max:500',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
        ]);

        $validated['slug'] = Course::uniqueSlug($validated['title']);
        $validated['status'] = $request->has('status');
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        unset($validated['library_thumbnail']);

        $resolvedThumb = admin_resolve_uploaded_or_library($request, 'thumbnail', 'library_thumbnail', 'assets/images/courses');
        if ($resolvedThumb) {
            $validated['thumbnail'] = $resolvedThumb;
        } else {
            unset($validated['thumbnail']);
        }

        $course = Course::create($validated);

        Toastr::success('কোর্স তৈরি হয়েছে!', 'Success');

        return redirect()->route('admin.courses.lessons.index', $course);
    }

    public function edit(Course $course)
    {
        return view('admin.course.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        $validated = $request->validate([
            'title'            => 'required|string|max:255',
            'description'      => 'nullable|string',
            'price'            => 'required|numeric|min:0',
            'sort_order'       => 'nullable|integer|min:0',
            'thumbnail'        => 'nullable|image|mimes:jpeg,png,jpg,webp',
            'library_thumbnail'=> 'nullable|string|max:500',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
        ]);

        $validated['status'] = $request->has('status');
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        unset($validated['library_thumbnail'], $validated['thumbnail']);

        if ($request->filled('title') && $request->input('title') !== $course->title) {
            $validated['slug'] = Course::uniqueSlug($validated['title'], $course->id);
        }

        $resolvedThumb = admin_resolve_uploaded_or_library($request, 'thumbnail', 'library_thumbnail', 'assets/images/courses', $course->thumbnail);
        if ($resolvedThumb) {
            $validated['thumbnail'] = $resolvedThumb;
        }

        $course->update($validated);

        Toastr::success('কোর্স আপডেট হয়েছে!', 'Success');

        return redirect()->route('admin.courses.index');
    }

    public function destroy(Course $course)
    {
        $course->delete();
        Toastr::success('কোর্স ডিলিট হয়েছে!', 'Success');

        return redirect()->route('admin.courses.index');
    }
}
