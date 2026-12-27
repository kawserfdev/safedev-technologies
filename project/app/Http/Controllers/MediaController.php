<?php

namespace App\Http\Controllers;

use App\Services\AdminImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class MediaController extends Controller
{
    /**
     * Serve an uploaded image at its stable /media/{path} URL.
     *
     * In MEDIA_STORAGE=supabase mode, images that exist in the public
     * Supabase bucket redirect there; anything not migrated yet falls
     * back to the local copies below, exactly as before.
     */
    public function show(string $path): BinaryFileResponse|RedirectResponse
    {
        $path = str_replace(['\\', "\0"], ['/', ''], $path);
        $path = ltrim($path, '/');

        if ($path === '' || str_contains($path, '..')) {
            abort(404);
        }

        if (str_starts_with($path, 'assets/')) {
            $path = substr($path, strlen('assets/'));
        }

        $storageRelative = str_starts_with($path, 'images/')
            ? $path
            : 'images/' . ltrim($path, '/');

        $redirectUrl = app(AdminImageUploadService::class)
            ->supabaseRedirectUrl('assets/' . $storageRelative);

        if ($redirectUrl !== null) {
            return redirect()->away($redirectUrl, 302, [
                'Cache-Control' => 'public, max-age=3600',
            ]);
        }

        $storageFull = storage_path('app/public/' . str_replace('/', DIRECTORY_SEPARATOR, $storageRelative));
        if (is_file($storageFull) && is_readable($storageFull)) {
            return $this->fileResponse($storageFull);
        }

        $bundledStorage = base_path('storage/app/public/' . str_replace('/', DIRECTORY_SEPARATOR, $storageRelative));
        if (is_file($bundledStorage) && is_readable($bundledStorage)) {
            return $this->fileResponse($bundledStorage);
        }

        $publicDisk = Storage::disk('public')->path($storageRelative);
        if (is_file($publicDisk) && is_readable($publicDisk)) {
            return $this->fileResponse($publicDisk);
        }

        $legacyPath = 'assets/' . $storageRelative;
        foreach (site_asset_candidates($legacyPath) as $fullPath) {
            try {
                if (@is_file($fullPath) && @is_readable($fullPath)) {
                    return $this->fileResponse($fullPath);
                }
            } catch (\Throwable $e) {
                continue;
            }
        }

        abort(404);
    }

    /** Temporary: upload bundled images to the Supabase bucket. Token-guarded. */
    public function migrate(\Illuminate\Http\Request $request): \Illuminate\Http\JsonResponse
    {
        $token = (string) env('MEDIA_MIGRATE_TOKEN', '');
        if ($token === '' || ! hash_equals($token, (string) $request->query('token', ''))) {
            abort(404);
        }
        $disk = Storage::disk('supabase');
        $exts = ['jpg','jpeg','png','gif','webp','svg','bmp','ico','avif'];
        $seen = []; $uploaded = 0; $skipped = 0; $failed = [];
        $roots = [dirname(base_path()) . '/assets/images', public_path('assets/images')];
        foreach ($roots as $root) {
            if (! is_dir($root)) continue;
            $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS));
            foreach ($it as $f) {
                if (! $f->isFile() || ! in_array(strtolower($f->getExtension()), $exts, true)) continue;
                $rel = ltrim(str_replace('\\', '/', substr($f->getPathname(), strlen($root))), '/');
                $key = 'images/' . $rel;
                if (isset($seen[$key])) continue;
                $seen[$key] = true;
                try {
                    try { if ($disk->exists($key)) { $skipped++; continue; } } catch (\Throwable $e) {}
                    $disk->put($key, file_get_contents($f->getPathname()));
                    $uploaded++;
                } catch (\Throwable $e) { $failed[] = $key . ': ' . $e->getMessage() . ' | ' . ($e->getPrevious() ? $e->getPrevious()->getMessage() : ''); }
            }
        }
        return response()->json(['found' => count($seen), 'uploaded' => $uploaded, 'skipped' => $skipped, 'failed' => $failed]);
    }

    private function fileResponse(string $fullPath): BinaryFileResponse
    {
        return response()->file($fullPath, [
            'Cache-Control' => 'public, max-age=604800',
        ]);
    }
}
