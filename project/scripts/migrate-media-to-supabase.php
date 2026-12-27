<?php

/**
 * One-time migration: upload the repo's existing images to the public
 * Supabase Storage bucket "media" under the images/ prefix.
 *
 * Sources (first copy of each key wins, later differing copies are
 * reported as conflicts and skipped):
 *   1. <repo>/assets/images/**            -> images/**
 *   2. <repo>/project/public/assets/images/** -> images/**
 *
 * This mirrors the DB relative paths (assets/images/...) and the bucket
 * keys AdminImageUploadService writes (images/...), so /media/{path}
 * URLs keep working unchanged after MEDIA_STORAGE=supabase.
 *
 * Usage:
 *   php project/scripts/migrate-media-to-supabase.php --dry-run
 *   php project/scripts/migrate-media-to-supabase.php [--force]
 *   php project/scripts/migrate-media-to-supabase.php --verify
 *
 * --dry-run  list what would be uploaded; needs no credentials.
 * --force    re-upload even when the object already exists in the bucket.
 * --verify   only check (HEAD) that every local image exists in the bucket.
 * Default    upload missing objects, skip ones already in the bucket.
 *
 * Required env for upload/verify (values never printed):
 *   SUPABASE_STORAGE_ENDPOINT    e.g. https://<ref>.storage.supabase.co/storage/v1/s3
 *   SUPABASE_STORAGE_ACCESS_KEY  S3 access key from the Supabase dashboard
 *   SUPABASE_STORAGE_SECRET_KEY  matching S3 secret key
 * Optional env:
 *   SUPABASE_STORAGE_BUCKET      default "media"
 *   SUPABASE_STORAGE_REGION      default "ap-southeast-1"
 */

declare(strict_types=1);

$options = getopt('', ['dry-run', 'force', 'verify', 'help']);
if (isset($options['help'])) {
    fwrite(STDOUT, "Usage: php migrate-media-to-supabase.php [--dry-run] [--force] [--verify]\n");
    exit(0);
}
$dryRun = isset($options['dry-run']);
$force = isset($options['force']);
$verifyOnly = isset($options['verify']);

$projectDir = dirname(__DIR__);
$repoDir = dirname($projectDir);
$sources = [
    $repoDir . '/assets/images',
    $projectDir . '/public/assets/images',
];
$imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'bmp', 'ico', 'avif'];

/** @var array<string, array{path: string, size: int, hash: string}> $files key => info */
$files = [];
$conflicts = [];

foreach ($sources as $sourceRoot) {
    if (! is_dir($sourceRoot)) {
        fwrite(STDERR, "Source not found, skipping: {$sourceRoot}\n");
        continue;
    }

    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($sourceRoot, FilesystemIterator::SKIP_DOTS)
    );

    foreach ($iterator as $fileInfo) {
        if (! $fileInfo->isFile()) {
            continue;
        }
        $ext = strtolower($fileInfo->getExtension());
        if (! in_array($ext, $imageExtensions, true)) {
            continue;
        }

        $absolute = $fileInfo->getPathname();
        $relative = ltrim(str_replace('\\', '/', substr($absolute, strlen($sourceRoot))), '/');
        $key = 'images/' . $relative;
        $hash = (string) hash_file('sha256', $absolute);

        if (isset($files[$key])) {
            if ($files[$key]['hash'] !== $hash) {
                $conflicts[] = $key;
            }
            continue;
        }

        $files[$key] = [
            'path' => $absolute,
            'size' => (int) $fileInfo->getSize(),
            'hash' => $hash,
        ];
    }
}

ksort($files);
$totalBytes = array_sum(array_column($files, 'size'));
printf(
    "Found %d unique images (%.2f MB) across %d source folders.\n",
    count($files),
    $totalBytes / 1048576,
    count($sources)
);
foreach (array_unique($conflicts) as $key) {
    fwrite(STDERR, "Conflict (same key, different content; first copy kept): {$key}\n");
}

if ($dryRun) {
    foreach ($files as $key => $info) {
        printf("[dry-run] %s (%d bytes) <- %s\n", $key, $info['size'], $info['path']);
    }
    echo "Dry run only; nothing uploaded.\n";
    exit(0);
}

$endpoint = rtrim((string) getenv('SUPABASE_STORAGE_ENDPOINT'), '/');
$accessKey = (string) getenv('SUPABASE_STORAGE_ACCESS_KEY');
$secretKey = (string) getenv('SUPABASE_STORAGE_SECRET_KEY');
$bucket = (string) (getenv('SUPABASE_STORAGE_BUCKET') ?: 'media');
$region = (string) (getenv('SUPABASE_STORAGE_REGION') ?: 'ap-southeast-1');

$missing = [];
foreach ([
    'SUPABASE_STORAGE_ENDPOINT' => $endpoint,
    'SUPABASE_STORAGE_ACCESS_KEY' => $accessKey,
    'SUPABASE_STORAGE_SECRET_KEY' => $secretKey,
] as $name => $value) {
    if ($value === '') {
        $missing[] = $name;
    }
}
if ($missing !== []) {
    fwrite(STDERR, 'Missing env: ' . implode(', ', $missing) . ". Nothing uploaded.\n");
    exit(2);
}
if (! extension_loaded('curl')) {
    fwrite(STDERR, "The curl PHP extension is required. Nothing uploaded.\n");
    exit(2);
}

function mimeTypeFor(string $key): string
{
    return match (strtolower(pathinfo($key, PATHINFO_EXTENSION))) {
        'jpg', 'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'gif' => 'image/gif',
        'webp' => 'image/webp',
        'svg' => 'image/svg+xml',
        'bmp' => 'image/bmp',
        'ico' => 'image/x-icon',
        'avif' => 'image/avif',
        default => 'application/octet-stream',
    };
}

/**
 * One S3 request against the Supabase S3-compatible endpoint, signed
 * with AWS Signature Version 4 (path-style addressing).
 *
 * @return array{status: int, body: string}
 */
function s3Request(
    string $method,
    string $key,
    ?string $body,
    string $contentType,
    string $endpoint,
    string $bucket,
    string $region,
    string $accessKey,
    string $secretKey
): array {
    $encodedKey = implode('/', array_map('rawurlencode', explode('/', $key)));
    $url = $endpoint . '/' . rawurlencode($bucket) . '/' . $encodedKey;
    $host = (string) parse_url($endpoint, PHP_URL_HOST);
    $path = (string) parse_url($url, PHP_URL_PATH);

    $now = new DateTimeImmutable('now', new DateTimeZone('UTC'));
    $amzDate = $now->format('Ymd\THis\Z');
    $dateStamp = $now->format('Ymd');
    $payloadHash = hash('sha256', $body ?? '');

    $canonicalHeaders = "host:{$host}\nx-amz-content-sha256:{$payloadHash}\nx-amz-date:{$amzDate}\n";
    $signedHeaders = 'host;x-amz-content-sha256;x-amz-date';
    $canonicalRequest = implode("\n", [
        $method,
        $path,
        '',
        $canonicalHeaders,
        $signedHeaders,
        $payloadHash,
    ]);

    $scope = "{$dateStamp}/{$region}/s3/aws4_request";
    $stringToSign = implode("\n", [
        'AWS4-HMAC-SHA256',
        $amzDate,
        $scope,
        hash('sha256', $canonicalRequest),
    ]);

    $signingKey = hash_hmac('sha256', 'aws4_request',
        hash_hmac('sha256', 's3',
            hash_hmac('sha256', $region,
                hash_hmac('sha256', $dateStamp, 'AWS4' . $secretKey, true),
                true),
            true),
        true);
    $signature = hash_hmac('sha256', $stringToSign, $signingKey);
    $authorization = "AWS4-HMAC-SHA256 Credential={$accessKey}/{$scope}, "
        . "SignedHeaders={$signedHeaders}, Signature={$signature}";

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 120,
        CURLOPT_HTTPHEADER => [
            'Authorization: ' . $authorization,
            'x-amz-content-sha256: ' . $payloadHash,
            'x-amz-date: ' . $amzDate,
            'Content-Type: ' . $contentType,
        ],
    ]);
    if ($body !== null) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
    }
    if ($method === 'HEAD') {
        curl_setopt($ch, CURLOPT_NOBODY, true);
    }

    $responseBody = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    if ($responseBody === false) {
        throw new RuntimeException('cURL error: ' . $error);
    }

    return ['status' => $status, 'body' => (string) $responseBody];
}

$uploaded = 0;
$skipped = 0;
$present = 0;
$absent = [];
$failed = [];

foreach ($files as $key => $info) {
    try {
        if ($verifyOnly || ! $force) {
            $head = s3Request('HEAD', $key, null, mimeTypeFor($key),
                $endpoint, $bucket, $region, $accessKey, $secretKey);

            if ($head['status'] === 200) {
                $present++;
                if (! $verifyOnly) {
                    $skipped++;
                    echo "[skip] {$key} (already in bucket)\n";
                }
                continue;
            }
            if ($head['status'] !== 404) {
                $failed[] = "{$key} (HEAD HTTP {$head['status']})";
                continue;
            }
            if ($verifyOnly) {
                $absent[] = $key;
                continue;
            }
        }

        $body = (string) file_get_contents($info['path']);
        $put = s3Request('PUT', $key, $body, mimeTypeFor($key),
            $endpoint, $bucket, $region, $accessKey, $secretKey);

        if ($put['status'] >= 200 && $put['status'] < 300) {
            $uploaded++;
            echo "[upload] {$key}\n";
        } else {
            $failed[] = "{$key} (PUT HTTP {$put['status']})";
        }
    } catch (Throwable $e) {
        $failed[] = "{$key} ({$e->getMessage()})";
    }
}

if ($verifyOnly) {
    printf("Verify: %d present, %d missing, %d failed.\n", $present, count($absent), count($failed));
    foreach ($absent as $key) {
        echo "[missing] {$key}\n";
    }
} else {
    printf("Done: %d uploaded, %d skipped (already present), %d failed.\n", $uploaded, $skipped, count($failed));
}
foreach ($failed as $failure) {
    fwrite(STDERR, "[failed] {$failure}\n");
}

exit($failed === [] && $absent === [] ? 0 : 1);
