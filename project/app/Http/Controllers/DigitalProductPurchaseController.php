<?php

namespace App\Http\Controllers;

use App\Models\License;
use App\Models\Product;
use App\Models\ProductOrder;
use App\Services\CreativePayService;
use App\Services\DigitalProductPurchaseService;
use App\Services\GoogleDriveService;
use App\Services\PaymentNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DigitalProductPurchaseController extends Controller
{
    public function __construct(
        private readonly DigitalProductPurchaseService $purchaseService,
        private readonly GoogleDriveService $drive
    ) {
        $this->middleware('auth')->only(['checkoutForm', 'checkout']);
    }

    public function checkoutForm(Product $product)
    {
        if (!$product->is_digital || !$product->status) {
            abort(404);
        }

        if (!$product->isDeliverableDigital()) {
            return redirect()->route('frontend.product.details', $product->slug)
                ->with('error', 'এই ডিজিটাল প্রোডাক্ট এখনো সেটআপ করা হয়নি।');
        }

        $user = Auth::user();
        if (!$user->email) {
            return redirect()->route('user.dashboard')
                ->with('error', 'অর্ডার করতে প্রোফাইলে ইমেইল যোগ করুন।');
        }

        return view('frontend.digital_product_checkout', compact('product', 'user'));
    }

    public function checkout(Request $request, Product $product, CreativePayService $pay)
    {
        $plans = $product->purchasePlans();
        $plan = (string) $request->input('plan', array_key_first($plans) ?? 'lifetime');
        if (!isset($plans[$plan])) {
            return redirect()->route('digital-product.checkout', $product)
                ->withInput()
                ->withErrors(['plan' => 'Please choose a valid plan.']);
        }

        $domain = $this->resolveInstallDomain($request, $product);
        if ($domain === false) {
            return redirect()->route('digital-product.checkout', $product)
                ->withInput()
                ->withErrors(['install_domain' => session('install_domain_error', 'Please enter a valid domain.')]);
        }

        $billingCycle = $plan === 'lifetime' ? null : $plan;
        $setupFee = $billingCycle ? $product->subscriptionSetupFee() : 0.0;

        return $this->initiatePayment($product, $pay, $domain, $billingCycle, $plans[$plan]['price'] + $setupFee, $setupFee);
    }

    /**
     * @return string|null|false null = domain not required, string = valid domain, false = invalid
     */
    private function resolveInstallDomain(Request $request, Product $product): string|null|false
    {
        if (!$product->needsDomainAtCheckout()) {
            return null;
        }

        $rawDomain = trim((string) $request->input('install_domain'));
        if ($rawDomain === '' || mb_strlen($rawDomain) > 255) {
            session()->flash('install_domain_error', 'যে ডোমেইনে প্রোডাক্ট ইনস্টল করবেন সেটি লিখুন।');

            return false;
        }

        $domain = License::normalizeHostInput($rawDomain);
        if (!$domain || !preg_match('/^(?=.{4,253}$)(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,63}$/i', $domain)) {
            session()->flash('install_domain_error', 'সঠিক ডোমেইন লিখুন, যেমন: example.com');

            return false;
        }

        return $domain;
    }

    private function initiatePayment(Product $product, CreativePayService $pay, ?string $domain, ?string $billingCycle = null, ?float $amount = null, float $setupFee = 0.0)
    {
        $amount ??= (float) $product->price;
        if (!$product->is_digital || !$product->status || !$product->isDeliverableDigital()) {
            abort(404);
        }

        $user = Auth::user();
        if (!$user->email) {
            return redirect()->route('user.dashboard')
                ->with('error', 'অর্ডার করতে প্রোফাইলে ইমেইল প্রয়োজন।');
        }

        if (!$pay->isConfigured()) {
            return redirect()->route('frontend.product.details', $product->slug)
                ->with('error', 'পেমেন্ট গেটওয়ে সেটআপ হয়নি। অ্যাডমিনের সাথে যোগাযোগ করুন।');
        }

        if ($domain && License::where('domain_name', $domain)->exists()) {
            return redirect()->route('digital-product.checkout', $product)->withInput()->withErrors([
                'install_domain' => 'এই ডোমেইনের জন্য ইতোমধ্যে একটি লাইসেন্স রয়েছে। অন্য ডোমেইন দিন।',
            ]);
        }

        $order = $this->purchaseService->createPendingOrder(
            $product,
            ['name' => $user->name, 'email' => $user->email, 'phone' => $user->phone ?? null],
            $user->id,
            $domain,
            $billingCycle,
            $amount,
            $setupFee
        );

        $requestData = [
            'full_name'    => $user->name,
            'email'        => $user->email,
            'amount'       => $amount,
            'metadata'     => [
                'type'          => 'digital_product_purchase',
                'order_id'      => $order->id,
                'product_id'    => $product->id,
                'domain'        => $domain,
                'billing_cycle' => $billingCycle,
            ],
            'redirect_url' => route('digital-product.payment.success'),
            'cancel_url'   => route('digital-product.payment.cancel', $product),
            'webhook_url'  => route('digital-product.payment.webhook'),
        ];

        try {
            $result = $pay->createCheckout($requestData);
            if (!empty($result['payment_url'])) {
                $order->update(['invoice_id' => $result['invoice_id'] ?? null]);
                return redirect()->away($result['payment_url']);
            }

            return redirect()->route('frontend.product.details', $product->slug)
                ->with('error', 'পেমেন্ট গেটওয়েতে সমস্যা হয়েছে।');
        } catch (\Throwable $e) {
            Log::error('Digital product checkout error', ['error' => $e->getMessage()]);
            return redirect()->route('frontend.product.details', $product->slug)
                ->with('error', 'সার্ভার এরর। আবার চেষ্টা করুন।');
        }
    }

    public function paymentSuccess(Request $request, CreativePayService $pay)
    {
        $invoiceId = $request->get('invoice_id');

        try {
            $result = $pay->verify($invoiceId);
            if (!$result) {
                return $this->thankYou('error', 'পেমেন্ট ভেরিফিকেশন ব্যর্থ হয়েছে।');
            }

            if (!isset($result['status']) || !in_array($result['status'], ['COMPLETED', 'SUCCESS', 'PENDING'], true)) {
                return $this->thankYou('error', 'পেমেন্ট সম্পন্ন হয়নি।');
            }

            $meta = is_string($result['metadata']) ? json_decode($result['metadata'], true) : $result['metadata'];
            if (($meta['type'] ?? '') !== 'digital_product_purchase') {
                return $this->thankYou('error', 'অবৈধ পেমেন্ট।');
            }

            $order = null;
            if (in_array($result['status'], ['COMPLETED', 'SUCCESS'], true)) {
                $order = $this->purchaseService->markPaid(
                    ProductOrder::findOrFail($meta['order_id']),
                    $invoiceId
                );
            }

            if ($result['status'] === 'PENDING') {
                $order = ProductOrder::with('product')->find($meta['order_id'] ?? null);
                if ($order?->user_id) {
                    Auth::loginUsingId($order->user_id);
                }
                app(PaymentNotificationService::class)->notifyByInvoice($invoiceId, 'pending', 'gateway_return');
                return $this->thankYou(
                    'pending',
                    $this->pendingMessage($order, 'আপনার পেমেন্ট যাচাইাধীন (Pending)। Admin approve হলে ডাউনলোড স্বয়ংক্রিয়ভাবে unlock হবে।'),
                    $order,
                    $invoiceId
                );
            }

            if (!$order) {
                return $this->thankYou('error', 'অর্ডার প্রসেস করা যায়নি।');
            }

            if ($order->user_id) {
                Auth::loginUsingId($order->user_id);
            }

            return $this->redirectAfterPaid($order);
        } catch (\Throwable $e) {
            Log::error('Digital product payment success error', ['error' => $e->getMessage()]);
            return $this->thankYou('error', 'পেমেন্ট প্রসেস করতে সমস্যা হয়েছে।');
        }
    }

    public function paymentCancel(Product $product)
    {
        return redirect()->route('frontend.product.details', $product->slug)
            ->with('error', 'পেমেন্ট বাতিল হয়েছে।');
    }

    public function paymentWebhook(Request $request, CreativePayService $pay)
    {
        if (!$pay->validateWebhookRequest($request)) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $data = $request->all();
        if (!isset($data['status'], $data['metadata'])) {
            return response()->json(['message' => 'Invalid data'], 400);
        }

        $meta = is_string($data['metadata']) ? json_decode($data['metadata'], true) : $data['metadata'];
        if (($meta['type'] ?? '') === 'digital_product_purchase') {
            $isSuccess = in_array($data['status'], ['COMPLETED', 'SUCCESS'], true);
            $this->purchaseService->processWebhookMeta($meta, $data['invoice_id'] ?? null, $isSuccess);
        }

        return response()->json(['message' => 'Success']);
    }

    public function orderSuccessPage(string $token)
    {
        $order = ProductOrder::with(['product', 'license'])->where('download_token', $token)->firstOrFail();

        if ($order->status === 'pending') {
            return $this->thankYou(
                'pending',
                $this->pendingMessage($order),
                $order,
                $order->invoice_id
            );
        }

        if (!$order->isPaid()) {
            abort(403, 'অর্ডার paid নয়।');
        }

        if ($order->isSubscription()) {
            return $this->subscriptionSetupPage($order);
        }

        app(\App\Services\DigitalProductDriveAccessService::class)->grantForOrder($order);
        $order->refresh()->load(['product', 'license']);

        if ($order->deliveryProduct()->deliversViaDriveFolder()) {
            return $this->redirectAfterPaid($order);
        }

        return view('frontend.digital_product_success', compact('order'));
    }

    public function downloadPage(string $token)
    {
        $order = ProductOrder::with(['product', 'license'])->where('download_token', $token)->firstOrFail();

        if ($order->status === 'pending') {
            $gs = DB::table('generalsettings')->first();
            return view('frontend.digital_product_thankyou', [
                'type'      => 'pending',
                'message'   => $this->pendingMessage($order),
                'order'     => $order,
                'invoiceId' => $order->invoice_id,
                'gs'        => $gs,
            ]);
        }

        if (!$order->isPaid()) {
            abort(403, 'অর্ডার paid নয়।');
        }

        if ($order->isSubscription()) {
            return $this->subscriptionSetupPage($order);
        }

        if ($order->deliveryProduct()->deliversViaDriveFolder()) {
            return $this->redirectAfterPaid($order);
        }

        return view('frontend.digital_product_success', compact('order'));
    }

    private function pendingMessage(?ProductOrder $order, string $default = 'পেমেন্ট যাচাইাধীন। Confirm হলে download unlock হবে।'): string
    {
        if ($order?->isSubscription()) {
            return 'পেমেন্ট যাচাইাধীন। Confirm হলে নেমসার্ভার ও অ্যাডমিন অ্যাক্সেস My services-এ দেখাবে।';
        }

        return $default;
    }

    private function subscriptionSetupPage(ProductOrder $order)
    {
        $order->loadMissing(['product', 'license']);
        $access = $order->managedAccess();
        abort_unless($access, 404);

        $gs = DB::table('generalsettings')->first();

        return view('frontend.subscription_setup', compact('order', 'access', 'gs'));
    }

    public function download(string $token)
    {
        $order = ProductOrder::with('product')->where('download_token', $token)->firstOrFail();

        if ($order->isSubscription()) {
            return redirect()->route('digital-product.order.success', ['token' => $order->download_token]);
        }

        $product = $order->deliveryProduct();

        if ($product->deliversViaDriveFolder()) {
            return redirect()->route('user.digital-downloads.index')
                ->with('error', 'এই প্রোডাক্ট Google Drive ফোল্ডার access দিয়ে deliver হয়।');
        }

        if (!$order->canDownload()) {
            abort(403, $order->isPaid()
                ? 'ডাউনলোড লিমিট শেষ হয়েছে।'
                : 'পেমেন্ট সম্পন্ন হয়নি।');
        }

        $fileId = $product->google_drive_file_id;
        if (!$fileId) {
            abort(404, 'ফাইল পাওয়া যায়নি।');
        }

        if (!$this->drive->isConfigured()) {
            abort(503, 'Google Drive সেটআপ হয়নি।');
        }

        try {
            $filename = $product->digital_file_name ?: null;
            $order->increment('download_count');

            return $this->drive->streamFileResponse($fileId, $filename);
        } catch (\Throwable $e) {
            Log::error('Digital product download error', ['order' => $order->id, 'error' => $e->getMessage()]);
            abort(500, 'ডাউনলোড ব্যর্থ হয়েছে। সাপোর্টে যোগাযোগ করুন।');
        }
    }

    private function thankYou(string $type, string $message, ?ProductOrder $order = null, ?string $invoiceId = null)
    {
        $gs = DB::table('generalsettings')->first();
        return view('frontend.digital_product_thankyou', compact('gs', 'type', 'message', 'order', 'invoiceId'));
    }

    private function redirectAfterPaid(ProductOrder $order)
    {
        $order->loadMissing('product');

        if ($order->isSubscription()) {
            return redirect()->route('digital-product.order.success', ['token' => $order->download_token])
                ->with('success', 'পেমেন্ট সফল! এখন ডোমেইনের নেমসার্ভার আমাদের সার্ভারে কানেক্ট করুন।');
        }

        if ($order->deliveryProduct()->deliversViaDriveFolder()) {
            if (!$order->hasDriveAccess()) {
                app(\App\Services\DigitalProductDriveAccessService::class)->grantForOrder($order);
                $order->refresh();
            }

            $message = 'পেমেন্ট সফল! এখন ক্লায়েন্ট এরিয়া থেকে ফোল্ডার ও ফাইল ব্রাউজ করে ডাউনলোড করুন।';

            if (auth()->check()) {
                return redirect()->route('user.digital-downloads.browse', $order->id)
                    ->with('success', $message);
            }

            return redirect()->route('user.digital-downloads.index')
                ->with('success', $message);
        }

        return redirect()->route('digital-product.order.success', ['token' => $order->download_token])
            ->with('success', 'পেমেন্ট সফল! লাইসেন্স তৈরি হয়েছে—এখন ফাইল ডাউনলোড করুন।');
    }

}
