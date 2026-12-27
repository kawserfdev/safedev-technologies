<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use League\Flysystem\FileAttributes;

class AdminMediaLibraryService
{
    private const IMAGE_EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'bmp', 'ico'];

    public function __construct(
        private readonly AdminImageUploadService $uploader
    ) {
    }

    /**
     * @return list<array{path: string, folder: string, name: string, url: string, size: int, modified: int}>
     */
    public function list(?string $folder = null, ?string $search = null): array
    {
        $folder = $this->normalizeFolderFilter($folder);
        $search = $search !== null ? mb_strtolower(trim($search)) : null;
        $items = [];

        foreach ($this->scanRoots() as $absoluteRoot => $relativePrefix) {
            if (! is_dir($absoluteRoot)) {
                continue;
            }

            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($absoluteRoot, \FilesystemIterator::SKIP_DOTS)
            );

            foreach ($iterator as $fileInfo) {
                if (! $fileInfo->isFile()) {
                    continue;
                }

                $ext = strtolower($fileInfo->getExtension());
                if (! in_array($ext, self::IMAGE_EXTENSIONS, true)) {
                    continue;
                }

                $absolute = $fileInfo->getPathname();
                $relativeFromRoot = ltrim(str_replace('\\', '/', substr($absolute, strlen($absoluteRoot))), '/');
                $relative = rtrim($relativePrefix, '/') . ($relativeFromRoot !== '' ? '/' . $relativeFromRoot : '');
                $relative = $this->uploader->normalizeAssetsImagesRelative($relative);

                if (strtolower(basename($relative)) === 'noimage.png') {
                    continue;
                }

                $itemFolder = trim(str_replace('assets/images/', '', dirname($relative)), '/');
                if ($itemFolder === '.' || $itemFolder === '') {
                    $itemFolder = 'root';
                }

                if ($folder !== null && $folder !== '' && $itemFolder !== $folder) {
                    continue;
                }

                $name = basename($relative);
                if ($search !== null && $search !== '' && ! str_contains(mb_strtolower($name), $search) && ! str_contains(mb_strtolower($itemFolder), $search)) {
                    continue;
                }

                $items[$relative] = [
                    'path' => $relative,
                    'folder' => $itemFolder,
                    'name' => $name,
                    'url' => asset_image($relative),
                    'size' => (int) $fileInfo->getSize(),
                    'modified' => (int) $fileInfo->getMTime(),
                ];
            }
        }

        // Supabase mode: merge the bucket listing with the local scan, so
        // bucket-only uploads show up and not-yet-migrated local files
        // remain visible as a fallback.
        if ($this->uploader->usesSupabaseStorage()) {
            foreach ($this->bucketItems($folder, $search) as $relative => $item) {
                $items[$relative] ??= $item;
            }
        }

        $list = array_values($items);
        usort($list, fn ($a, $b) => $b['modified'] <=> $a['modified']);

        return $list;
    }

    /**
     * @return list<string>
     */
    public function folders(): array
    {
        $folders = [];
        foreach ($this->list() as $item) {
            $folders[$item['folder']] = true;
        }

        $keys = array_keys($folders);
        sort($keys);

        return $keys;
    }

    public function delete(string $relativePath): void
    {
        $relativePath = $this->uploader->normalizeAssetsImagesRelative($relativePath);
        $directory = dirname($relativePath);
        $filename = basename($relativePath);

        if ($filename === '' || $filename === '.' || $filename === '..' || $directory === '.' || $directory === '') {
            throw new \InvalidArgumentException('Invalid media file.');
        }

        if (! str_starts_with($directory, 'assets/images')) {
            throw new \InvalidArgumentException('Invalid media folder.');
        }

        // Prefer deleting the resolved live file first, then every mirrored copy.
        $absolute = $this->uploader->resolveExistingAbsolutePath($relativePath);
        if ($absolute !== null && is_file($absolute)) {
            @chmod($absolute, 0666);
            if (! @unlink($absolute) && is_file($absolute)) {
                throw new \RuntimeException('Could not delete image file: ' . $absolute);
            }
        }

        // deletePublic removes every local copy and, in supabase mode,
        // the bucket object as well (bucket-only files included).
        $this->uploader->deletePublic($directory, $filename);

        // Final sweep: if listing roots still see this file, force-remove.
        foreach ($this->scanRoots() as $absoluteRoot => $relativePrefix) {
            $relativeFromImages = ltrim(str_replace('assets/images', '', $relativePath), '/');
            $candidate = rtrim($absoluteRoot, '/\\') . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativeFromImages);
            if (is_file($candidate)) {
                @chmod($candidate, 0666);
                if (! @unlink($candidate) && is_file($candidate)) {
                    throw new \RuntimeException('Could not delete image from folder: ' . $candidate);
                }
            }
        }
    }

    public function upload(\Illuminate\Http\UploadedFile $file, string $folder = 'library'): string
    {
        $folder = $this->sanitizeFolderName($folder) ?: 'library';
        $directory = 'assets/images/' . $folder;
        $filename = $this->uploader->storePublic($file, $directory);

        return $directory . '/' . $filename;
    }

    /**
     * Bucket listing keyed by DB relative path (assets/images/...).
     * Returns an empty array when the bucket cannot be reached, leaving
     * the local scan as the fallback.
     *
     * @return array<string, array{path: string, folder: string, name: string, url: string, size: int, modified: int}>
     */
    private function bucketItems(?string $folder, ?string $search): array
    {
        try {
            $contents = Storage::disk('supabase')->listContents('images', true);
        } catch (\Throwable) {
            return [];
        }

        $items = [];

        foreach ($contents as $entry) {
            if (! $entry instanceof FileAttributes) {
                continue;
            }

            $key = trim(str_replace('\\', '/', $entry->path()), '/');
            $ext = strtolower(pathinfo($key, PATHINFO_EXTENSION));

            if (! str_starts_with($key, 'images/') || ! in_array($ext, self::IMAGE_EXTENSIONS, true)) {
                continue;
            }

            $relative = 'assets/' . $key;

            if (strtolower(basename($relative)) === 'noimage.png') {
                continue;
            }

            $itemFolder = trim(str_replace('assets/images/', '', dirname($relative)), '/');
            if ($itemFolder === '.' || $itemFolder === '') {
                $itemFolder = 'root';
            }

            if ($folder !== null && $folder !== '' && $itemFolder !== $folder) {
                continue;
            }

            $name = basename($relative);
            if ($search !== null && $search !== '' && ! str_contains(mb_strtolower($name), $search) && ! str_contains(mb_strtolower($itemFolder), $search)) {
                continue;
            }

            $items[$relative] = [
                'path' => $relative,
                'folder' => $itemFolder,
                'name' => $name,
                'url' => asset_image($relative),
                'size' => (int) ($entry->fileSize() ?? 0),
                'modified' => (int) ($entry->lastModified() ?? 0),
            ];
        }

        return $items;
    }

    /**
     * @return array<string, string> absoluteRoot => relativePrefix (assets/images or assets/images/sub)
     */
    private function scanRoots(): array
    {
        $roots = [];

        $storageImages = storage_path('app/public/images');
        if (is_dir($storageImages)) {
            $roots[$storageImages] = 'assets/images';
        }

        foreach (site_asset_storage_roots() as $root) {
            $dir = $root . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'images';
            if (is_dir($dir)) {
                $roots[$dir] = 'assets/images';
            }
        }

        $publicImages = public_path('assets/images');
        if (is_dir($publicImages)) {
            $roots[$publicImages] = 'assets/images';
        }

        return $roots;
    }

    private function normalizeFolderFilter(?string $folder): ?string
    {
        if ($folder === null || trim($folder) === '') {
            return null;
        }

        $folder = trim(str_replace('\\', '/', $folder), '/');
        if (str_starts_with($folder, 'assets/images/')) {
            $folder = substr($folder, strlen('assets/images/'));
        }

        return $this->sanitizeFolderName($folder);
    }

    private function sanitizeFolderName(string $folder): string
    {
        $folder = trim(str_replace('\\', '/', $folder), '/');
        $folder = preg_replace('#[^a-zA-Z0-9/_-]#', '', $folder) ?? '';
        $folder = trim($folder, '/');

        if (str_contains($folder, '..')) {
            return '';
        }

        return $folder;
    }
}
