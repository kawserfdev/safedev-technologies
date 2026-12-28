<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\License;
use App\Models\ProductOrder;
use App\Services\DigitalProductDriveAccessService;
use App\Services\GoogleDriveService;
use Illuminate\Http\Request;

class ProductOrderController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth:admin', 'admin.otp']);
    }

    public function index(Request $request)
    {
        $status = strtolower(trim((string) $request->query('status', 'all')));
        if (!in_array($status, ['all', 'paid', 'pending', 'failed', 'cancelled'], true)) {
            $status = 'all';
        }

        $type = strtolower(trim((string) $request->query('type', 'all')));
        if (!in_array($type, ['all', 'subscription', 'digital'], true)) {
            $type = 'all';
        }

        $search = trim((string) $request->query('q', ''));
        $cycleKeys = array_keys(License::CYCLES);

        $query = ProductOrder::with(['product', 'license', 'user'])->latest('id');

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        if ($type === 'subscription') {
            $query->whereIn('billing_cycle', $cycleKeys);
        } elseif ($type === 'digital') {
            $query->where(function ($q) use ($cycleKeys) {
                $q->whereNull('billing_cycle')
                    ->orWhereNotIn('billing_cycle', $cycleKeys);
            });
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('customer_name', 'like', '%' . $search . '%')
                    ->orWhere('customer_email', 'like', '%' . $search . '%')
                    ->orWhere('customer_phone', 'like', '%' . $search . '%')
                    ->orWhere('install_domain', 'like', '%' . $search . '%')
                    ->orWhere('invoice_id', 'like', '%' . $search . '%')
                    ->orWhereHas('product', fn ($pq) => $pq->where('name', 'like', '%' . $search . '%'));
            });
        }

        $orders = $query->paginate(20)->withQueryString();

        $stats = [
            'total'         => ProductOrder::count(),
            'paid'          => ProductOrder::where('status', 'paid')->count(),
            'pending'       => ProductOrder::where('status', 'pending')->count(),
            'subscriptions' => ProductOrder::whereIn('billing_cycle', $cycleKeys)->count(),
            'drive_pending' => ProductOrder::where('status', 'paid')
                ->where(function ($q) use ($cycleKeys) {
                    $q->whereNull('billing_cycle')
                        ->orWhereNotIn('billing_cycle', $cycleKeys);
                })
                ->whereNull('drive_access_granted_at')
                ->count(),
        ];

        $driveConfigured = app(GoogleDriveService::class)->isConfigured();

        return view('admin.product-orders.index', compact(
            'orders',
            'stats',
            'status',
            'type',
            'search',
            'driveConfigured'
        ));
    }

    public function grantDriveAccess(ProductOrder $order)
    {
        if (!$order->isPaid()) {
            return redirect()->back()->with('error', 'শুধুমাত্র Paid অর্ডারে Google Drive অ্যাক্সেস দেওয়া যাবে।');
        }

        if ($order->isSubscription()) {
            return redirect()->back()->with('error', 'সাবস্ক্রিপশন অর্ডারের জন্য Google Drive অ্যাক্সেস প্রযোজ্য নয়।');
        }

        if (!app(GoogleDriveService::class)->isConfigured()) {
            return redirect()->back()->with('error', 'Google Drive সার্ভিস অ্যাকাউন্ট কনফিগার করা নেই (GOOGLE_DRIVE_SERVICE_ACCOUNT_JSON বা service account JSON ফাইল সেট করুন)।');
        }

        $granted = app(DigitalProductDriveAccessService::class)->grantForOrder($order);

        if ($granted) {
            return redirect()->back()->with('success', 'Order #DP-' . str_pad((string) $order->id, 6, '0', STR_PAD_LEFT) . ' এর জন্য Google Drive অ্যাক্সেস সফলভাবে দেওয়া হয়েছে।');
        }

        return redirect()->back()->with('error', 'Google Drive অ্যাক্সেস দেওয়া যায়নি। প্রোডাক্টে Drive File/Folder ID, ক্রেতার ইমেইল এবং Service Account পারমিশন চেক করুন।');
    }

    public function resetDownloads(ProductOrder $order)
    {
        if ($order->isSubscription()) {
            return redirect()->back()->with('error', 'সাবস্ক্রিপশন অর্ডারে ফাইল ডাউনলোড লিমিট নেই।');
        }

        $order->update([
            'download_count' => 0,
            'download_limit' => max(3, (int) $order->download_limit),
        ]);

        return redirect()->back()->with('success', 'Order #DP-' . str_pad((string) $order->id, 6, '0', STR_PAD_LEFT) . ' এর ডাউনলোড কাউন্ট রিসেট করা হয়েছে।');
    }
}
