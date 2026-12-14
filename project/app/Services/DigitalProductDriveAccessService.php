<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductOrder;
use App\Support\AppLogger;

class DigitalProductDriveAccessService
{
    public function __construct(
        private readonly GoogleDriveService $drive
    ) {
    }

    public function grantForOrder(ProductOrder $order): bool
    {
        $order->loadMissing('product');
        $product = $order->deliveryProduct();

        if (!$order->isPaid()) {
            AppLogger::drive('warning', 'Drive grant skipped: order not paid', [
                'order_id' => $order->id,
                'status'   => $order->status,
            ]);

            return false;
        }

        if ($order->isSubscription()) {
            return false;
        }

        if (!$product->hasDirectDownload() && !$product->hasDriveFolderAccess()) {
            AppLogger::drive('warning', 'Drive grant skipped: product has no Drive delivery configured', [
                'order_id'   => $order->id,
                'product_id' => $order->product_id,
            ]);

            return false;
        }

        $email = $this->resolveOrderCustomerEmail($order);
        if ($email === null) {
            AppLogger::drive('warning', 'Drive grant skipped: invalid customer_email', [
                'order_id' => $order->id,
                'email'    => $order->customer_email,
            ]);

            return false;
        }

        if (!$this->drive->isConfigured()) {
            AppLogger::drive('error', 'Drive grant skipped: service account JSON not readable', [
                'order_id' => $order->id,
                'path'     => $this->drive->serviceAccountPath(),
            ]);

            return false;
        }

        if ($order->drive_access_granted_at) {
            $grantedEmail = $this->drive->normalizeEmail($order->drive_access_email);
            if ($grantedEmail === $email) {
                return true;
            }

            AppLogger::drive('error', 'Drive grant blocked: already granted to another email', [
                'order_id'       => $order->id,
                'customer_email' => $email,
                'granted_email'  => $order->drive_access_email,
            ]);

            return false;
        }

        $itemIds = $this->collectShareItemIds($product);
        if ($itemIds === []) {
            AppLogger::drive('error', 'Drive grant skipped: no file/folder ID on product', [
                'order_id'   => $order->id,
                'product_id' => $order->product_id,
            ]);

            return false;
        }

        $grantedAny = false;
        $permissionId = null;

        foreach ($itemIds as $type => $itemId) {
            if ($this->ensureItemAccess($order, $itemId, $email, $type)) {
                $grantedAny = true;
            }
        }

        if ($grantedAny) {
            $order->update([
                'drive_access_granted_at' => now(),
                'drive_access_email'      => $email,
                'drive_permission_id'     => $permissionId,
            ]);

            AppLogger::drive('info', 'Drive access recorded in database', [
                'order_id' => $order->id,
                'email'    => $email,
            ]);
        } else {
            AppLogger::drive('error', 'Drive grant failed for all items', [
                'order_id' => $order->id,
                'email'    => $email,
                'items'    => array_keys($itemIds),
            ]);
        }

        return $grantedAny;
    }

    /** @return array<string, string> */
    private function collectShareItemIds(Product $product): array
    {
        $items = [];

        if ($product->hasDirectDownload()) {
            $fileId = $this->resolveFileId($product);
            if ($fileId) {
                $items['file'] = $fileId;
            }
        }

        if ($product->hasDriveFolderAccess()) {
            $folderId = trim((string) $product->google_drive_folder_id);
            if ($folderId !== '') {
                $items['folder'] = $folderId;
            }
        }

        return $items;
    }

    private function ensureItemAccess(ProductOrder $order, string $itemId, string $email, string $type): bool
    {
        try {
            if ($this->drive->userHasAccess($itemId, $email)) {
                AppLogger::drive('info', 'Drive access already exists for customer', [
                    'order_id' => $order->id,
                    'email'    => $email,
                    'type'     => $type,
                ]);

                return true;
            }

            $result = $this->drive->grantUserAccess(
                $itemId,
                $email,
                (string) config('digital_product.drive_access.role', 'reader')
            );

            AppLogger::drive('info', 'Drive access granted to customer Gmail', [
                'order_id' => $order->id,
                'email'    => $email,
                'type'     => $type,
                'item_id'  => $itemId,
                'notify'   => !$result['already_existed'],
            ]);

            return true;
        } catch (\Throwable $e) {
            AppLogger::drive('error', 'Drive API error: ' . $e->getMessage(), [
                'order_id' => $order->id,
                'email'    => $email,
                'type'     => $type,
                'item_id'  => $itemId,
            ]);

            return false;
        }
    }

    private function resolveFileId(Product $product): ?string
    {
        $raw = trim((string) $product->google_drive_file_id);
        if ($raw === '') {
            return null;
        }

        return $this->drive->extractFileId($raw) ?: $raw;
    }

    private function resolveOrderCustomerEmail(ProductOrder $order): ?string
    {
        return $this->drive->normalizeEmail($order->customer_email);
    }
}
