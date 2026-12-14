<?php

namespace App\Http\Controllers;

use App\Http\Controllers\User\ClientController;
use App\Models\License;
use App\Models\LicenseRenewalOrder;
use App\Services\CreativePayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Subscription payment started from the popup on the client's own site (no login needed).
 * The link is a signed URL issued by the license-notice API, so it can only target a real subscription.
 */
class SubscriptionPayController extends Controller
{
    public function start(Request $request, License $license, CreativePayService $pay)
    {
        if (!$request->hasValidSignature()) {
            return $this->result('error', 'This payment link is invalid. Please use the Pay button on your site or dashboard.');
        }

        if (!$license->isSubscription() || (float) $license->renewal_price <= 0) {
            return $this->result('error', 'This license has no payable subscription.');
        }

        if (!$license->canPaySubscription()) {
            return $this->result('success', 'Your subscription is already paid till ' . $license->expiry_date->format('d M Y') . '. No payment is needed right now.');
        }

        if (!$pay->isConfigured()) {
            return $this->result('error', 'Payment gateway is not configured. Please contact support.');
        }

        $user = $license->user;
        $order = LicenseRenewalOrder::create([
            'user_id'       => $license->user_id,
            'license_id'    => $license->id,
            'amount'        => $license->renewalAmount(),
            'setup_fee'     => $license->renewalSetupFee(),
            'billing_cycle' => $license->billing_cycle,
            'status'        => 'pending',
            'notes'         => 'Paid from client site popup',
        ]);

        try {
            $result = $pay->createCheckout([
                'full_name'    => $user->name ?? $license->domain_name,
                'email'        => $user->email ?? ('billing@' . $license->domain_name),
                'amount'       => (float) $order->amount,
                'metadata'     => [
                    'user_id'    => $license->user_id,
                    'license_id' => $license->id,
                    'order_id'   => $order->id,
                    'type'       => 'license_renewal',
                ],
                'redirect_url' => route('subscription.pay.done'),
                'cancel_url'   => route('subscription.pay.done', ['cancelled' => 1]),
                'webhook_url'  => route('user.license.renew.webhook'),
            ]);

            if (!empty($result['payment_url'])) {
                return redirect()->away($result['payment_url']);
            }
            Log::error('Subscription popup checkout: no payment_url', ['license_id' => $license->id, 'response' => $result]);
        } catch (\Throwable $e) {
            Log::error('Subscription popup checkout error', ['license_id' => $license->id, 'error' => $e->getMessage()]);
        }

        return $this->result('error', 'Could not start the payment. Please try again.');
    }

    public function done(Request $request, CreativePayService $pay)
    {
        $invoiceId = $request->input('invoice_id');
        if ($request->boolean('cancelled') && !$invoiceId) {
            return $this->result('cancelled', 'Payment was cancelled. You can close this window and try again any time.');
        }
        if (!$invoiceId) {
            return $this->result('error', 'Invalid payment data.');
        }

        try {
            $result = $pay->verify($invoiceId);
            $status = strtoupper(trim((string) ($result['status'] ?? '')));
            $meta = $result['metadata'] ?? [];
            $meta = is_string($meta) ? (json_decode($meta, true) ?: []) : (array) $meta;

            if (($meta['type'] ?? '') !== 'license_renewal' || empty($meta['license_id'])) {
                return $this->result('error', 'Invalid payment.');
            }
            $license = License::find((int) $meta['license_id']);
            if (!$license) {
                return $this->result('error', 'License not found.');
            }

            if (in_array($status, ['COMPLETED', 'SUCCESS'], true)) {
                app(ClientController::class)->completeLicenseRenewalOrder($license->id, $invoiceId);
                $license->refresh();

                return $this->result('success', 'Payment successful! Your subscription for ' . $license->domain_name
                    . ' is active until ' . optional($license->expiry_date)->format('d M Y') . '. You can close this window.');
            }
            if ($status === 'PENDING') {
                return $this->result('pending', 'Your payment is being verified. The subscription will be activated as soon as it is confirmed.');
            }
        } catch (\Throwable $e) {
            Log::error('Subscription popup payment verify error', ['invoice_id' => $invoiceId, 'error' => $e->getMessage()]);
        }

        return $this->result('error', 'Payment could not be verified.');
    }

    private function result(string $type, string $message)
    {
        $gs = DB::table('generalsettings')->first();

        return response()->view('frontend.subscription_pay_result', compact('type', 'message', 'gs'));
    }
}
