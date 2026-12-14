<?php

namespace App\Services;

use Symfony\Component\HttpFoundation\BinaryFileResponse;

/** Zips a folder under resources/ on the fly, filling {{PLACEHOLDERS}} with this server's URLs. */
class PluginPackager
{
    public function download(string $sourceDir, string $zipName, array $replace): BinaryFileResponse
    {
        $root = resource_path($sourceDir);
        abort_unless(is_dir($root), 404);

        $tmp = tempnam(sys_get_temp_dir(), 'plg');
        $zip = new \ZipArchive();
        abort_unless($zip->open($tmp, \ZipArchive::OVERWRITE) === true, 500);

        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS));
        foreach ($files as $file) {
            $relative = str_replace('\\', '/', substr($file->getPathname(), strlen($root) + 1));
            $zip->addFromString($relative, strtr((string) file_get_contents($file->getPathname()), $replace));
        }
        $zip->close();

        return response()->download($tmp, $zipName, ['Content-Type' => 'application/zip'])->deleteFileAfterSend();
    }
}
