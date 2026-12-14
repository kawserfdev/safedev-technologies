<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth:admin', 'admin.otp']);
    }

    public function index()
    {
        $blogs = Blog::orderByDesc('published_at')->orderByDesc('id')->get();

        return view('admin.blog.index', compact('blogs'));
    }

    public function create()
    {
        return view('admin.blog.create', ['data' => new Blog(['status' => true, 'published_at' => now()])]);
    }

    public function store(Request $request)
    {
        $input = $this->validated($request);
        $input['slug'] = Blog::uniqueSlug($request->input('slug') ?: $input['title']);
        $input['admin_id'] = auth('admin')->id();
        $input['author'] = $input['author'] ?: auth('admin')->user()?->name;

        $resolvedImage = admin_resolve_uploaded_or_library($request, 'image', 'library_image', Blog::IMAGE_DIR);
        if (! $resolvedImage) {
            return back()->withInput()->withErrors(['image' => 'Featured image is required.']);
        }
        $input['image'] = $resolvedImage;

        Blog::create($input);

        return redirect()->route('admin.blog.index')->with('success', 'Post published successfully!');
    }

    public function edit($id)
    {
        return view('admin.blog.edit', ['data' => Blog::findOrFail($id)]);
    }

    public function update(Request $request, $id)
    {
        $data = Blog::findOrFail($id);
        $input = $this->validated($request);
        $input['slug'] = Blog::uniqueSlug($request->input('slug') ?: $input['title'], $data->id);

        $input['admin_id'] = $data->admin_id ?: auth('admin')->id();

        $resolvedImage = admin_resolve_uploaded_or_library($request, 'image', 'library_image', Blog::IMAGE_DIR, $data->image);
        if ($resolvedImage) {
            $input['image'] = $resolvedImage;
        }

        $data->update($input);

        return redirect()->route('admin.blog.index')->with('success', 'Post updated successfully!');
    }

    public function destroy($id)
    {
        $data = Blog::findOrFail($id);
        $this->deleteUpload($data->image);
        $this->deleteUpload($data->author_photo);
        $data->delete();

        return redirect()->back()->with('success', 'Post deleted successfully!');
    }

    private function validated(Request $request): array
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'categories' => 'nullable|string|max:255',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'nullable|string',
            'author' => 'nullable|string|max:120',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'published_at' => 'nullable|date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'library_image' => 'nullable|string|max:500',
        ]);

        $input = $request->only(['title', 'categories', 'excerpt', 'content', 'author', 'meta_title', 'meta_description']);
        $input['status'] = $request->boolean('status');
        $input['published_at'] = $request->input('published_at') ?: now();

        return $input;
    }

    private function deleteUpload(?string $file): void
    {
        if ($file && ! str_contains($file, '/')) {
            admin_delete_image(Blog::IMAGE_DIR, $file);
        }
    }
}
