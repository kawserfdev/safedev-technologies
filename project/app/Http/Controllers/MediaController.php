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

    private function fileResponse(string $fullPath): BinaryFileResponse
    {
        return response()->file($fullPath, [
            'Cache-Control' => 'public, max-age=604800',
        ]);
    }
}
