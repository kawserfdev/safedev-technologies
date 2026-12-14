<?php

namespace App\Services;

use App\Models\License;
use App\Models\Product;
use App\Models\ProductOrder;
use App\Models\User;
use App\Support\AppLogger;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class DigitalProductPurchaseService
{
    public function createPendingOrder(
        Product $product,
        array $customer,
        ?int $userId = null,
        ?string $installDomain = null,
        ?string $billingCycle = null,
        ?float $amount = null,
        float $setupFee = 0.0
    ): ProductOrder
    {
        return ProductOrder::create([
            'product_id'       => $product->id,
            'product_snapshot' => ProductOrder::buildProductSnapshot($product),
            'user_id'          => $userId,
            'customer_name'    => $customer['name'],
            'customer_email'   => $customer['email'],
            'customer_phone'   => $customer['phone'] ?? null,
            'install_domain'   => $installDomain,
            'billing_cycle'    => $billingCycle,
            'amount'           => $amount ?? $product->price,
            'setup_fee'        => $setupFee,
            'status'           => 'pending',
            'download_token'   => Str::random(48),
            'download_limit'   => max(1, (int) ($product->download_limit ?: config('digital_product.default_download_limit', 3))),
        ]);
    }

    public function markPaid(ProductOrder $order, ?string $invoiceId): ProductOrder
    {
        $justPaid = false;

        $finalOrder = DB::transaction(function () use ($order, $invoiceId, &$justPaid) {
            $lockedOrder = ProductOrder::query()->lockForUpdate()->findOrFail($order->id);

            if (!$lockedOrder->isPaid()) {
                $lockedOrder->update([
                    'status'     => 'paid',
                    'invoice_id' => $invoiceId ?: $lockedOrder->invoice_id,
                    'paid_at'    => now(),
                ]);
                $justPaid = true;
            }

            if (!$lockedOrder->license_id && $lockedOrder->install_domain && $lockedOrder->user_id) {
                $this->attachOrCreateLicense($lockedOrder);
            }

            $lockedOrder = $lockedOrder->fresh(['product', 'license']);

            $driveGranted = app(DigitalProductDriveAccessService::class)->grantForOrder($lockedOrder);
            $lockedOrder = $lockedOrder->fresh(['product', 'license']);

            AppLogger::payment('info', 'Digital product markPaid', [
                'order_id'      => $lockedOrder->id,
                'invoice_id'    => $invoiceId,
                'just_paid'     => $justPaid,
                'drive_granted' => $driveGranted || $lockedOrder->hasDriveAccess(),
                'customer_email'=> $lockedOrder->customer_email,
            ]);

            return $lockedOrder;
        });

        if ($justPaid) {
            $finalOrder = $finalOrder->fresh(['product', 'license']);
            app(DigitalProductOrderMailService::class)->sendPaidDownloadEmail($finalOrder);
        }

        return $finalOrder;
    }

    private function attachOrCreateLicense(ProductOrder $order): void
    {
        $domain = License::normalizeHostInput($order->install_domain);
        $user = User::find($order->user_id);

        if (!$domain || !$user) {
            Log::warning('Theme license generation skipped: missing domain or user', ['order_id' => $order->id]);
            return;
        }

        $existing = License::where('domain_name', $domain)->first();
        if ($existing) {
            if ((int) $existing->user_id === (int) $user->id) {
                $order->update(['license_id' => $existing->id]);
            } else {
                Log::error('Theme license domain belongs to another user', [
                    'order_id' => $order->id,
                    'domain' => $domain,
                    'license_id' => $existing->id,
                ]);
            }
            return;
        }

        try {
            $license = app(LicensePurchaseService::class)->createLicense(
                $user,
                $domain,
                LicensePurchaseService::PUBLIC_VALIDITY
            );
            $this->applySubscription($license, $order);
            $order->update(['license_id' => $license->id]);
        } catch (\Illuminate\Database\QueryException $exception) {
            $existing = License::where('domain_name', $domain)->first();
            if ($existing && (int) $existing->user_id === (int) $user->id) {
                $order->update(['license_id' => $existing->id]);
                return;
            }

            throw $exception;
        }
    }

    private function applySubscription(License $license, ProductOrder $order): void
    {
        $license->update(['product_id' => $order->product_id]);

        $cycle = License::CYCLES[$order->billing_cycle] ?? null;
        if (!$cycle) {
            return;
        }

        $setupFee = (float) $order->setup_fee;

        $license->update([
            'billing_cycle'    => $order->billing_cycle,
            'renewal_price'    => (float) $order->amount - (float) $order->setup_fee,
            'setup_fee'        => max(0, $setupFee),
            'setup_fee_due_at' => $setupFee > 0 ? now()->addYearNoOverflow() : null,
            'expiry_date'      => now()->addMonthsNoOverflow($cycle['months']),
        ]);

        LicenseService::pushToClientSite(
            $license->domain_name,
            $license->license_key,
            $license->signature_key,
            $license->expiry_date->toDateString()
        );
    }

    public function markFailed(ProductOrder $order): void
    {
        if ($order->status === 'pending') {
            $order->update(['status' => 'failed']);
        }
    }

    public function processWebhookMeta(array $meta, ?string $invoiceId, bool $isSuccess): ?ProductOrder
    {
        $orderId = $meta['order_id'] ?? null;
        if (!$orderId) {
            return null;
        }

        $order = ProductOrder::find($orderId);
        if (!$order) {
            return null;
        }

        if ($isSuccess) {
            return $this->markPaid($order, $invoiceId);
        }

        $this->markFailed($order);

        return $order;
    }

    public function findByInvoice(string $invoiceId): ?ProductOrder
    {
        return ProductOrder::where('invoice_id', $invoiceId)->first();
    }
}
