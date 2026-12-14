<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentTransaction;
use App\Services\CreativePayService;
use Illuminate\Http\Request;

class PaymentManageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function index(Request $request)
    {
        $status = $request->get('status', 'pending');
        $query = PaymentTransaction::platform()->orderByDesc('id');

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        $payments = $query->paginate(25)->appends(['status' => $status]);
        $counts = [
            'pending'   => PaymentTransaction::platform()->where('status', 'pending')->count(),
            'completed' => PaymentTransaction::platform()->where('status', 'completed')->count(),
            'failed'    => PaymentTransaction::platform()->where('status', 'failed')->count(),
        ];

        return view('admin.payments.index', compact('payments', 'status', 'counts'));
    }

    public function approve($id, CreativePayService $pay)
    {
        $txn = PaymentTransaction::platform()->findOrFail($id);
        if ($txn->status !== 'pending') {
            return back()->with('error', 'এই পেমেন্ট ইতিমধ্যে প্রসেস হয়েছে।');
        }
        $pay->approveAndActivate($txn, 'Admin approved');
        return back()->with('success', 'পেমেন্ট অনুমোদিত, অর্ডার Paid ও সার্ভিস Activate হয়েছে।');
    }

    public function reject($id, CreativePayService $pay)
    {
        $txn = PaymentTransaction::platform()->findOrFail($id);
        if ($txn->status !== 'pending') {
            return back()->with('error', 'এই পেমেন্ট ইতিমধ্যে প্রসেস হয়েছে।');
        }
        $pay->reject($txn, 'Admin rejected');
        return back()->with('success', 'পেমেন্ট প্রত্যাখ্যান করা হয়েছে।');
    }

    public function destroy($id)
    {
        $txn = PaymentTransaction::platform()->findOrFail($id);
        $invoice = $txn->invoice_id;
        $txn->delete();

        return back()->with('success', $invoice . ' পেমেন্ট ডিলিট করা হয়েছে।');
    }

    public function destroyBulk(Request $request)
    {
        $ids = collect($request->input('ids', []))
            ->map(fn ($id) => (int) $id)
            ->filter(fn ($id) => $id > 0)
            ->unique()
            ->values();

        if ($ids->isEmpty()) {
            return back()->with('error', 'কোনো পেমেন্ট সিলেক্ট করা হয়নি।');
        }

        $deleted = PaymentTransaction::platform()->whereIn('id', $ids)->delete();

        return back()->with('success', $deleted . 'টি পেমেন্ট ডিলিট করা হয়েছে।');
    }

    public function destroyAll(Request $request)
    {
        $status = $request->input('status', 'all');
        $query = PaymentTransaction::platform();

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        $deleted = $query->delete();

        return redirect()
            ->route('admin.payments.index', ['status' => $status ?: 'all'])
            ->with('success', $deleted . 'টি পেমেন্ট একসাথে ডিলিট করা হয়েছে।');
    }

    public function smsLogs(Request $request)
    {
        $status = $request->get('status', 'all');
        $query = \App\Models\PaymentSmsLog::platform()->orderByDesc('id');

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        $logs = $query->paginate(30)->appends(['status' => $status]);
        $counts = [
            'available' => \App\Models\PaymentSmsLog::platform()->where('status', 'available')->count(),
            'matched'   => \App\Models\PaymentSmsLog::platform()->where('status', 'matched')->count(),
            'ignored'   => \App\Models\PaymentSmsLog::platform()->where('status', 'ignored')->count(),
        ];

        return view('admin.payments.sms_logs', compact('logs', 'status', 'counts'));
    }
}
