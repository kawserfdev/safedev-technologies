<?php

namespace App\Console\Commands;

use App\Models\ProductOrder;
use App\Services\DigitalProductDriveAccessService;
use Illuminate\Console\Command;

class DriveGrantPendingCommand extends Command
{
    protected $signature = 'drive:grant-pending {--order=}';

    protected $description = 'Grant Google Drive access for paid orders missing drive_access_granted_at';

    public function handle(DigitalProductDriveAccessService $driveAccess): int
    {
        $query = ProductOrder::with('product')
            ->where('status', 'paid')
            ->whereNull('drive_access_granted_at')
            ->whereHas('product', fn ($q) => $q->where('drive_folder_access_enabled', true)
                ->whereNotNull('google_drive_folder_id')
                ->where('google_drive_folder_id', '!=', ''));

        if ($orderId = $this->option('order')) {
            $query->where('id', $orderId);
        }

        $orders = $query->orderBy('id')->get();

        if ($orders->isEmpty()) {
            $this->info('No pending Drive grants found.');

            return self::SUCCESS;
        }

        $ok = 0;
        $fail = 0;

        foreach ($orders as $order) {
            $result = $driveAccess->grantForOrder($order);
            $order->refresh();

            if ($result && $order->drive_access_granted_at) {
                $this->info("#{$order->id} OK → {$order->customer_email}");
                $ok++;
            } else {
                $this->error("#{$order->id} FAIL → {$order->customer_email}");
                $fail++;
            }
        }

        $this->line("Done: {$ok} OK, {$fail} failed. Check storage/logs/laravel.log for details.");

        return $fail > 0 ? self::FAILURE : self::SUCCESS;
    }
}
