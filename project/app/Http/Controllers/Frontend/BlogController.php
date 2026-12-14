<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('category', ''));

        $posts = Blog::published()
            ->when($search !== '', fn ($q) => $q->where(fn ($w) => $w->where('title', 'like', "%{$search}%")->orWhere('excerpt', 'like', "%{$search}%")))
            ->when($category !== '', fn ($q) => $q->where('categories', 'like', "%{$category}%"))
            ->paginate(9)
            ->withQueryString();

        return view('frontend.blog.index', [
            'posts' => $posts,
            'categories' => $this->categories(),
            'search' => $search,
            'category' => $category,
        ]);
    }

    public function show(string $slug)
    {
        $post = Blog::published()->where('slug', $slug)->firstOrFail();
        $post->increment('views');

        $related = Blog::published()->where('id', '!=', $post->id)->take(3)->get();
        $recent = Blog::published()->where('id', '!=', $post->id)->take(5)->get();

        return view('frontend.blog.show', [
            'post' => $post,
            'related' => $related,
            'recent' => $recent,
            'categories' => $this->categories(),
        ]);
    }

    private function categories(): array
    {
        return Blog::published()->pluck('categories')
            ->flatMap(fn ($c) => array_map('trim', explode(',', (string) $c)))
            ->filter()->countBy()->sortDesc()->all();
    }
}
