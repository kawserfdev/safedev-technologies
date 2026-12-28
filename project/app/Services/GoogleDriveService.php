<?php

namespace App\Services;

use App\Support\AppLogger;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class GoogleDriveService
{
    private ?array $credentials = null;

    public function isConfigured(): bool
    {
        return $this->resolveEnvCredentials() !== null || is_readable($this->serviceAccountPath());
    }

    private function resolveEnvCredentials(): ?array
    {
        $raw = trim((string) config('digital_product.google_drive.service_account_json', ''));
        if ($raw === '') {
            return null;
        }

        $decoded = json_decode($raw, true);
        if (!is_array($decoded)) {
            $base64 = base64_decode($raw, true);
            if ($base64 !== false) {
                $decoded = json_decode($base64, true);
            }
        }

        if (!is_array($decoded) || empty($decoded['client_email']) || empty($decoded['private_key'])) {
            return null;
        }

        return $decoded;
    }

    public function serviceAccountPath(): string
    {
        $path = trim((string) config('digital_product.google_drive.service_account_path', ''));

        if ($path !== '' && is_readable($path)) {
            return $path;
        }

        return storage_path('app/google-drive-service-account.json');
    }

    public function extractFileId(string $input): ?string
    {
        $input = trim($input);
        if ($input === '') {
            return null;
        }

        if (preg_match('#/folders/([a-zA-Z0-9_-]+)#', $input, $m)) {
            return null;
        }

        if (preg_match('#^[\w-]{10,}$#', $input) && !str_contains($input, '/')) {
            return $input;
        }

        if (preg_match('#/d/([a-zA-Z0-9_-]+)#', $input, $m)) {
            return $m[1];
        }

        if (preg_match('#[?&]id=([a-zA-Z0-9_-]+)#', $input, $m)) {
            return $m[1];
        }

        return null;
    }

    public function extractFolderId(string $input): ?string
    {
        $input = trim($input);
        if ($input === '') {
            return null;
        }

        if (preg_match('#/folders/([a-zA-Z0-9_-]+)#', $input, $m)) {
            return $m[1];
        }

        if (preg_match('#^[\w-]{10,}$#', $input) && !str_contains($input, '/')) {
            return $input;
        }

        return null;
    }

    /**
     * Share a Drive file/folder with exactly one user email (never public/link access).
     *
     * @return array{permission_id: ?string, email: string, already_existed: bool}
     */
    public function grantUserAccess(string $itemId, string $email, string $role = 'reader'): array
    {
        $email = $this->normalizeEmail($email);
        if ($email === null) {
            throw new RuntimeException('Invalid email for Drive access.');
        }

        $role = in_array($role, ['reader', 'commenter'], true) ? $role : 'reader';

        if ($this->userHasAccess($itemId, $email)) {
            return [
                'permission_id'   => null,
                'email'           => $email,
                'already_existed' => true,
            ];
        }

        $token = $this->accessToken();
        $response = Http::withToken($token)
            ->withQueryParameters([
                'sendNotificationEmail' => 'true',
                'supportsAllDrives'     => 'true',
            ])
            ->post("https://www.googleapis.com/drive/v3/files/{$itemId}/permissions", [
                'type'         => 'user',
                'role'         => $role,
                'emailAddress' => $email,
            ]);

        if (!$response->successful()) {
            $body = $response->body();
            if (str_contains($body, 'already exists') || str_contains($body, 'Permission already granted')) {
                return [
                    'permission_id'   => null,
                    'email'           => $email,
                    'already_existed' => true,
                ];
            }

            AppLogger::drive('error', 'Google Drive permission API failed', [
                'item_id' => $itemId,
                'email'   => $email,
                'http'    => $response->status(),
                'body'    => $body,
            ]);

            throw new RuntimeException('Google Drive permission failed: ' . $body);
        }

        return [
            'permission_id'   => $response->json('id'),
            'email'           => $email,
            'already_existed' => false,
        ];
    }

    public function userHasAccess(string $itemId, string $email): bool
    {
        $email = $this->normalizeEmail($email);
        if ($email === null) {
            return false;
        }

        $token = $this->accessToken();
        $response = Http::withToken($token)
            ->withQueryParameters([
                'fields'            => 'permissions(id,type,role,emailAddress)',
                'supportsAllDrives' => 'true',
            ])
            ->get("https://www.googleapis.com/drive/v3/files/{$itemId}/permissions");

        if (!$response->successful()) {
            return false;
        }

        foreach ($response->json('permissions') ?? [] as $permission) {
            if (($permission['type'] ?? '') !== 'user') {
                continue;
            }

            $permEmail = $this->normalizeEmail((string) ($permission['emailAddress'] ?? ''));
            if ($permEmail === $email) {
                return true;
            }
        }

        return false;
    }

    public function normalizeEmail(?string $email): ?string
    {
        $email = strtolower(trim((string) $email));

        return ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) ? $email : null;
    }

    public function folderWebUrl(string $folderId): string
    {
        return 'https://drive.google.com/drive/folders/' . $folderId;
    }

    public function fileWebUrl(string $fileId): string
    {
        $fileId = $this->extractFileId($fileId) ?: trim($fileId);

        return 'https://drive.google.com/file/d/' . $fileId . '/view';
    }

    public const FOLDER_MIME = 'application/vnd.google-apps.folder';

    /**
     * List immediate children of a Drive folder (folders first, then files).
     *
     * @return list<array{id: string, name: string, mimeType: string, is_folder: bool, size: ?int, modified_at: ?string}>
     */
    public function listFolderChildren(string $folderId): array
    {
        $folderId = $this->extractFolderId($folderId) ?: trim($folderId);
        if ($folderId === '') {
            throw new RuntimeException('Invalid Google Drive folder id.');
        }

        $token = $this->accessToken();
        $items = [];
        $pageToken = null;

        do {
            $query = [
                'q'                   => sprintf("'%s' in parents and trashed = false", $folderId),
                'fields'              => 'nextPageToken,files(id,name,mimeType,size,modifiedTime)',
                'pageSize'            => 200,
                'supportsAllDrives'   => 'true',
                'includeItemsFromAllDrives' => 'true',
                'orderBy'             => 'folder,name',
            ];
            if ($pageToken) {
                $query['pageToken'] = $pageToken;
            }

            $response = Http::withToken($token)
                ->withQueryParameters($query)
                ->get('https://www.googleapis.com/drive/v3/files');

            if (!$response->successful()) {
                AppLogger::drive('error', 'Google Drive list failed', [
                    'folder_id' => $folderId,
                    'http'      => $response->status(),
                    'body'      => $response->body(),
                ]);

                throw new RuntimeException('Google Drive folder list failed.');
            }

            foreach ($response->json('files') ?? [] as $file) {
                $mime = (string) ($file['mimeType'] ?? '');
                $items[] = [
                    'id'          => (string) ($file['id'] ?? ''),
                    'name'        => (string) ($file['name'] ?? 'Untitled'),
                    'mimeType'    => $mime,
                    'is_folder'   => $mime === self::FOLDER_MIME,
                    'size'        => isset($file['size']) ? (int) $file['size'] : null,
                    'modified_at' => $file['modifiedTime'] ?? null,
                ];
            }

            $pageToken = $response->json('nextPageToken');
        } while ($pageToken);

        usort($items, function (array $a, array $b) {
            if ($a['is_folder'] !== $b['is_folder']) {
                return $a['is_folder'] ? -1 : 1;
            }

            return strcasecmp($a['name'], $b['name']);
        });

        return array_values(array_filter($items, fn (array $i) => $i['id'] !== ''));
    }

    /**
     * @return array{id: string, name: string, mimeType: string, is_folder: bool, size: ?int, parents: list<string>}
     */
    public function getFileMeta(string $fileId): array
    {
        $fileId = $this->extractFileId($fileId) ?: $this->extractFolderId($fileId) ?: trim($fileId);
        $token = $this->accessToken();
        $response = Http::withToken($token)
            ->get("https://www.googleapis.com/drive/v3/files/{$fileId}", [
                'fields'            => 'id,name,mimeType,size,parents',
                'supportsAllDrives' => 'true',
            ]);

        if (!$response->successful()) {
            throw new RuntimeException('Google Drive file not found.');
        }

        $mime = (string) ($response->json('mimeType') ?? '');

        return [
            'id'        => (string) $response->json('id'),
            'name'      => (string) ($response->json('name') ?? 'Untitled'),
            'mimeType'  => $mime,
            'is_folder' => $mime === self::FOLDER_MIME,
            'size'      => $response->json('size') !== null ? (int) $response->json('size') : null,
            'parents'   => array_values(array_map('strval', $response->json('parents') ?? [])),
        ];
    }

    /** True when $itemId is the root folder itself or nested under it. */
    public function isUnderFolder(string $itemId, string $rootFolderId): bool
    {
        $itemId = $this->extractFileId($itemId) ?: $this->extractFolderId($itemId) ?: trim($itemId);
        $rootFolderId = $this->extractFolderId($rootFolderId) ?: trim($rootFolderId);

        if ($itemId === '' || $rootFolderId === '') {
            return false;
        }

        if ($itemId === $rootFolderId) {
            return true;
        }

        $guard = 0;
        $current = $itemId;

        while ($guard++ < 40) {
            try {
                $meta = $this->getFileMeta($current);
            } catch (\Throwable) {
                return false;
            }

            $parents = $meta['parents'];
            if ($parents === []) {
                return false;
            }

            if (in_array($rootFolderId, $parents, true)) {
                return true;
            }

            $current = $parents[0];
            if ($current === $rootFolderId) {
                return true;
            }
        }

        return false;
    }

    /**
     * Breadcrumb from root folder down to $folderId (inclusive).
     *
     * @return list<array{id: string, name: string}>
     */
    public function folderBreadcrumb(string $folderId, string $rootFolderId, string $rootLabel = 'Root'): array
    {
        $folderId = $this->extractFolderId($folderId) ?: trim($folderId);
        $rootFolderId = $this->extractFolderId($rootFolderId) ?: trim($rootFolderId);

        if ($folderId === $rootFolderId) {
            return [['id' => $rootFolderId, 'name' => $rootLabel]];
        }

        $chain = [];
        $current = $folderId;
        $guard = 0;

        while ($guard++ < 40) {
            $meta = $this->getFileMeta($current);
            array_unshift($chain, ['id' => $meta['id'], 'name' => $meta['name']]);

            if ($meta['id'] === $rootFolderId || in_array($rootFolderId, $meta['parents'], true)) {
                if ($meta['id'] !== $rootFolderId) {
                    array_unshift($chain, ['id' => $rootFolderId, 'name' => $rootLabel]);
                } else {
                    $chain[0]['name'] = $rootLabel;
                }
                break;
            }

            if ($meta['parents'] === []) {
                array_unshift($chain, ['id' => $rootFolderId, 'name' => $rootLabel]);
                break;
            }

            $current = $meta['parents'][0];
        }

        return $chain;
    }

    public function isGoogleWorkspaceFile(string $mimeType): bool
    {
        return str_starts_with($mimeType, 'application/vnd.google-apps.');
    }

    /**
     * Stream file from Google Drive without loading entire body into memory.
     */
    public function streamFileResponse(string $fileId, ?string $downloadName = null): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $token = $this->accessToken();
        $metaResponse = Http::withToken($token)
            ->get("https://www.googleapis.com/drive/v3/files/{$fileId}", [
                'fields' => 'name,mimeType,size',
                'supportsAllDrives' => 'true',
            ]);

        if (!$metaResponse->successful()) {
            throw new RuntimeException('Google Drive file not found or not shared with service account.');
        }

        $meta = $metaResponse->json();
        $driveName = $meta['name'] ?? 'download.zip';
        $filename = $this->resolveDownloadFilename($downloadName, $driveName);
        $mime = $this->resolveMimeType($meta['mimeType'] ?? null, $filename);

        return response()->streamDownload(function () use ($token, $fileId) {
            $downloadResponse = Http::withToken($token)
                ->withOptions(['stream' => true])
                ->get("https://www.googleapis.com/drive/v3/files/{$fileId}", [
                    'alt' => 'media',
                    'supportsAllDrives' => 'true',
                ]);

            if (!$downloadResponse->successful()) {
                throw new RuntimeException('Google Drive download failed.');
            }

            $body = $downloadResponse->toPsrResponse()->getBody();
            while (!$body->eof()) {
                echo $body->read(8192);
                if (function_exists('flush')) {
                    flush();
                }
            }
        }, $filename, [
            'Content-Type' => $mime,
        ]);
    }

    /**
     * @return array{body: string, filename: string, mime: string}
     */
    public function downloadFile(string $fileId): array
    {
        $token = $this->accessToken();
        $metaResponse = Http::withToken($token)
            ->get("https://www.googleapis.com/drive/v3/files/{$fileId}", [
                'fields' => 'name,mimeType,size',
                'supportsAllDrives' => 'true',
            ]);

        if (!$metaResponse->successful()) {
            throw new RuntimeException('Google Drive file not found or not shared with service account.');
        }

        $meta = $metaResponse->json();
        $downloadResponse = Http::withToken($token)
            ->withOptions(['stream' => true])
            ->get("https://www.googleapis.com/drive/v3/files/{$fileId}", [
                'alt' => 'media',
                'supportsAllDrives' => 'true',
            ]);

        if (!$downloadResponse->successful()) {
            throw new RuntimeException('Google Drive download failed.');
        }

        return [
            'body'     => $downloadResponse->body(),
            'filename' => $meta['name'] ?? 'download.zip',
            'mime'     => $meta['mimeType'] ?? 'application/octet-stream',
        ];
    }

    public function streamDownload(string $fileId): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $file = $this->downloadFile($fileId);

        return response()->streamDownload(function () use ($file) {
            echo $file['body'];
        }, $file['filename'], [
            'Content-Type' => $file['mime'],
        ]);
    }

    private function accessToken(): string
    {
        $scope = config('digital_product.google_drive.scope', 'https://www.googleapis.com/auth/drive');

        return Cache::remember('google_drive_access_token_' . md5($scope), 3300, function () use ($scope) {
            $creds = $this->credentials();
            $jwt = $this->buildJwt($creds, $scope);

            $response = Http::asForm()->post('https://oauth2.googleapis.com/token', [
                'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                'assertion'  => $jwt,
            ]);

            if (!$response->successful() || empty($response->json('access_token'))) {
                AppLogger::drive('error', 'Google Drive auth failed', [
                    'http' => $response->status(),
                    'body' => $response->body(),
                    'path' => $this->serviceAccountPath(),
                ]);

                throw new RuntimeException('Google Drive auth failed: ' . $response->body());
            }

            return (string) $response->json('access_token');
        });
    }

    private function credentials(): array
    {
        if ($this->credentials !== null) {
            return $this->credentials;
        }

        $envCreds = $this->resolveEnvCredentials();
        if ($envCreds !== null) {
            return $this->credentials = $envCreds;
        }

        $path = $this->serviceAccountPath();
        if (!is_readable($path)) {
            throw new RuntimeException('Google Drive service account JSON is not configured via GOOGLE_DRIVE_SERVICE_ACCOUNT_JSON or at: ' . $path);
        }

        $json = json_decode((string) file_get_contents($path), true);
        if (!is_array($json) || empty($json['client_email']) || empty($json['private_key'])) {
            throw new RuntimeException('Invalid Google Drive service account JSON.');
        }

        return $this->credentials = $json;
    }

    private function buildJwt(array $creds, string $scope): string
    {
        $header = $this->base64Url(json_encode(['alg' => 'RS256', 'typ' => 'JWT']));
        $now = time();
        $claim = $this->base64Url(json_encode([
            'iss'   => $creds['client_email'],
            'scope' => $scope,
            'aud'   => 'https://oauth2.googleapis.com/token',
            'iat'   => $now,
            'exp'   => $now + 3600,
        ]));

        $input = $header . '.' . $claim;
        $key = openssl_pkey_get_private($creds['private_key']);
        if ($key === false) {
            throw new RuntimeException('Invalid private key in service account JSON.');
        }

        openssl_sign($input, $signature, $key, OPENSSL_ALGO_SHA256);

        return $input . '.' . $this->base64Url($signature);
    }

    private function resolveDownloadFilename(?string $preferred, string $driveName): string
    {
        $driveName = trim($driveName) ?: 'download.zip';
        $preferred = trim((string) $preferred);

        if ($preferred === '') {
            return $driveName;
        }

        $driveExt = pathinfo($driveName, PATHINFO_EXTENSION);
        $preferredExt = pathinfo($preferred, PATHINFO_EXTENSION);

        if ($preferredExt !== '') {
            return $preferred;
        }

        if ($driveExt !== '') {
            return $preferred . '.' . $driveExt;
        }

        return $preferred;
    }

    private function resolveMimeType(?string $driveMime, string $filename): string
    {
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        return match ($ext) {
            'zip' => 'application/zip',
            'rar' => 'application/vnd.rar',
            '7z'  => 'application/x-7z-compressed',
            'pdf' => 'application/pdf',
            default => $driveMime ?: 'application/octet-stream',
        };
    }

    private function base64Url(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
}
