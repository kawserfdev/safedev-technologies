<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminMediaLibraryService;
use Illuminate\Http\Request;

class MediaLibraryController extends Controller
{
    public function __construct(
        private readonly AdminMediaLibraryService $media
    ) {
        $this->middleware(['auth:admin', 'admin.otp']);
    }

    public function index(Request $request)
    {
        $folder = $request->query('folder');
        $search = $request->query('q');
        $items = $this->media->list($folder, $search);
        $folders = $this->media->folders();

        return view('admin.media.index', compact('items', 'folders', 'folder', 'search'));
    }

    public function list(Request $request)
    {
        $folder = $request->query('folder');
        $search = $request->query('q');
        $items = $this->media->list($folder, $search);

        return response()->json([
            'ok' => true,
            'items' => $items,
            'folders' => $this->media->folders(),
            'count' => count($items),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|image|mimes:jpeg,jpg,png,gif,webp,svg|max:5120',
            'folder' => 'nullable|string|max:80',
        ]);

        try {
            $path = $this->media->upload($request->file('file'), (string) $request->input('folder', 'library'));
        } catch (\Throwable $e) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => $e->getMessage()], 422);
            }

            return back()->with('error', $e->getMessage());
        }

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'path' => $path,
                'url' => asset_image($path),
                'name' => basename($path),
                'folder' => trim(str_replace('assets/images/', '', dirname($path)), '/') ?: 'root',
            ]);
        }

        return redirect()
            ->route('admin.media.index')
            ->with('success', 'Image uploaded to media library.');
    }

    public function destroy(Request $request)
    {
        $request->validate([
            'path' => 'required|string|max:500',
        ]);

        try {
            $this->media->delete($request->input('path'));
        } catch (\Throwable $e) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => $e->getMessage()], 422);
            }

            return back()->with('error', $e->getMessage());
        }

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return back()->with('success', 'Image deleted.');
    }
}
