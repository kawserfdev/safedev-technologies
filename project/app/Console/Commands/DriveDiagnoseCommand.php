<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Models\ProductOrder;
use App\Services\GoogleDriveService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class DriveDiagnoseCommand extends Command
{
    protected $signature = 'drive:diagnose {--folder=}';

    protected $description = 'Test Google Drive service account + folder access (cPanel debug)';

    public function handle(GoogleDriveService $drive): int
    {
        $path = $drive->serviceAccountPath();

        $this->line('JSON path: ' . $path);
        $this->line('JSON readable: ' . (is_readable($path) ? 'YES' : 'NO'));
        $this->line('Configured: ' . ($drive->isConfigured() ? 'YES' : 'NO'));
        $this->line('Scope: ' . config('digital_product.google_drive.scope'));

        if (!$drive->isConfigured()) {
            $this->error('Service account JSON পাওয়া যায়নি বা read করা যাচ্ছে না।');
            $this->line('cPanel-এ upload করুন: storage/app/google-drive-service-account.json');
            $this->line('Permission: 640 বা 644, owner = cPanel user');

            return self::FAILURE;
        }

        $json = json_decode((string) file_get_contents($path), true);
        $this->line('Service account: ' . ($json['client_email'] ?? '?'));

        $folderId = $this->option('folder')
            ?: Product::whereNotNull('google_drive_folder_id')
                ->where('google_drive_folder_id', '!=', '')
                ->value('google_drive_folder_id')
            ?: '1ZiK0Etehxnxc1lE9fDgxovc1mJ7OeT04';

        $this->line('Folder ID: ' . $folderId);

        try {
            $ref = new \ReflectionClass($drive);
            $m = $ref->getMethod('accessToken');
            $m->setAccessible(true);
            $token = $m->invoke($drive);
            $this->info('Google auth: OK');

            $response = Http::withToken($token)
                ->get("https://www.googleapis.com/drive/v3/files/{$folderId}/permissions", [
                    'fields'            => 'permissions(id,type,role,emailAddress)',
                    'supportsAllDrives' => 'true',
                ]);

            if (!$response->successful()) {
                $this->error('Folder access FAIL HTTP ' . $response->status());
                $this->line($response->body());
                $this->warn('Folder-এ service account-কে Editor/Writer share করেছেন কিনা দেখুন।');

                return self::FAILURE;
            }

            $saFound = false;
            foreach ($response->json('permissions') ?? [] as $permission) {
                $email = (string) ($permission['emailAddress'] ?? '');
                if (str_contains($email, 'gserviceaccount.com')) {
                    $this->info("Folder share OK: {$email} ({$permission['role']})");
                    $saFound = true;
                }
            }

            if (!$saFound) {
                $this->error('Folder-এ service account email share করা নেই!');
                $this->line('Share করুন: ' . ($json['client_email'] ?? 'digital-download@...'));

                return self::FAILURE;
            }
        } catch (\Throwable $e) {
            $this->error('Error: ' . $e->getMessage());
            $this->warn('cPanel outbound HTTPS (googleapis.com) block আছে কিনা check করুন।');

            return self::FAILURE;
        }

        $pending = ProductOrder::where('status', 'paid')
            ->whereNull('drive_access_granted_at')
            ->whereHas('product', fn ($q) => $q->where('drive_folder_access_enabled', true)
                ->whereNotNull('google_drive_folder_id')
                ->where('google_drive_folder_id', '!=', ''))
            ->count();

        $this->line('Paid orders without Drive grant: ' . $pending);
        if ($pending > 0) {
            $this->warn('Fix: php artisan drive:grant-pending');
        }

        $this->info('Drive setup looks OK.');
        $this->line('');
        $this->line('Log files:');
        $this->line('  storage/logs/drive-' . date('Y-m-d') . '.log');
        $this->line('  storage/logs/payment-' . date('Y-m-d') . '.log');
        $this->line('  storage/logs/errors-' . date('Y-m-d') . '.log');

        return self::SUCCESS;
    }
}
