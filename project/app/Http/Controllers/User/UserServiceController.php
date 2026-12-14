<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\License;
use App\Models\LicenseRenewalOrder;
use App\Models\ProductOrder;
use Illuminate\Support\Facades\Auth;

class UserServiceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $services = License::with('product')
            ->where('user_id', Auth::id())
            ->subscriptions()
            ->orderByRaw('expiry_date IS NULL, expiry_date ASC')
            ->get();

        $pendingOrders = ProductOrder::with('product')
            ->where('user_id', Auth::id())
            ->subscriptions()
            ->where('status', 'pending')
            ->whereNull('license_id')
            ->latest('id')
            ->get();

        $stats = [
            'total'   => $services->count() + $pendingOrders->count(),
            'pending' => $pendingOrders->count(),
            'active' => $services->filter(fn (License $l) => $l->subscriptionState() === 'active')->count(),
            'due'    => $services->filter(fn (License $l) => $l->needsSubscriptionPayment())->count(),
            'next'   => $services->first(fn (License $l) => $l->expiry_date),
        ];

        return view('user.services.index', compact('services', 'pendingOrders', 'stats'));
    }

    public function show(License $license)
    {
        abort_unless((int) $license->user_id === (int) Auth::id() && $license->isSubscription(), 404);
        $license->load('product');

        $firstOrder = ProductOrder::where('license_id', $license->id)->where('status', 'paid')->oldest('id')->first();

        $payments = collect();
        if ($firstOrder) {
            $payments->push((object) [
                'date'      => $firstOrder->paid_at ?? $firstOrder->created_at,
                'label'     => 'First payment',
                'amount'    => (float) $firstOrder->amount,
                'setup_fee' => (float) $firstOrder->setup_fee,
                'status'    => 'paid',
                'invoice'   => $firstOrder->invoice_id,
            ]);
        }
        LicenseRenewalOrder::where('license_id', $license->id)
            ->whereIn('status', ['paid', 'pending'])
            ->latest('id')
            ->limit(50)
            ->get()
            ->each(fn (LicenseRenewalOrder $o) => $payments->push((object) [
                'date'      => $o->paid_at ?? $o->created_at,
                'label'     => 'Renewal',
                'amount'    => (float) $o->amount,
                'setup_fee' => (float) $o->setup_fee,
                'status'    => $o->status,
                'invoice'   => $o->invoice_id,
            ]));
        $payments = $payments->sortByDesc('date')->values();

        $access = $license->managedAccess();

        return view('user.services.show', compact('license', 'payments', 'access', 'firstOrder'));
    }
}
