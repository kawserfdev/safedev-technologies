<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Services\CourseEnrollmentService;
use App\Services\CreativePayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CourseController extends Controller
{
    public function __construct(
        private readonly CourseEnrollmentService $enrollmentService
    ) {
        $this->middleware('auth')->only(['buy']);
    }

    public function index()
    {
        $courses = Course::query()
            ->where('status', true)
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->withCount('activeLessons')
            ->get();

        return view('frontend.courses.index', compact('courses'));
    }

    public function show(Course $course)
    {
        if (!$course->status) {
            abort(404);
        }

        $course->load(['activeLessons']);
        $enrollment = Auth::check()
            ? $this->enrollmentService->findActiveEnrollment(Auth::user(), $course)
            : null;

        return view('frontend.courses.show', compact('course', 'enrollment'));
    }

    public function buy(Course $course, CreativePayService $pay)
    {
        if (!$course->status) {
            abort(404);
        }

        $user = Auth::user();
        if (!$user->email) {
            return redirect()->route('user.profile')
                ->with('error', 'কোর্স কিনতে প্রোফাইলে ইমেইল যোগ করুন।');
        }

        if ($this->enrollmentService->userHasAccess($user, $course)) {
            return redirect()->route('user.courses.learn', $course)
                ->with('success', 'আপনি ইতিমধ্যে এই কোর্সে enrolled।');
        }

        if ($course->isFree()) {
            $this->enrollmentService->enrollFree($course, $user);

            return redirect()->route('user.courses.learn', $course)
                ->with('success', 'ফ্রি কোর্সে enrollment সফল!');
        }

        if (!$pay->isConfigured()) {
            return redirect()->route('frontend.courses.show', $course)
                ->with('error', 'পেমেন্ট গেটওয়ে সেটআপ হয়নি।');
        }

        $enrollment = $this->enrollmentService->createPendingEnrollment($course, $user);

        $requestData = [
            'full_name'    => $user->name,
            'email'        => $user->email,
            'amount'       => $course->price,
            'metadata'     => [
                'type'          => 'course_enrollment',
                'enrollment_id' => $enrollment->id,
                'course_id'     => $course->id,
                'user_id'       => $user->id,
            ],
            'redirect_url' => route('course.payment.success'),
            'cancel_url'   => route('course.payment.cancel', $course),
            'webhook_url'  => route('course.payment.webhook'),
        ];

        try {
            $result = $pay->createCheckout($requestData);
            if (!empty($result['payment_url'])) {
                $enrollment->update(['invoice_id' => $result['invoice_id'] ?? null]);

                return redirect()->away($result['payment_url']);
            }

            return redirect()->route('frontend.courses.show', $course)
                ->with('error', 'পেমেন্ট গেটওয়েতে সমস্যা হয়েছে।');
        } catch (\Throwable $e) {
            Log::error('Course checkout error', ['error' => $e->getMessage()]);

            return redirect()->route('frontend.courses.show', $course)
                ->with('error', 'সার্ভার এরর। আবার চেষ্টা করুন।');
        }
    }

    public function paymentSuccess(Request $request, CreativePayService $pay)
    {
        $invoiceId = $request->get('invoice_id');

        try {
            $result = $pay->verify($invoiceId);
            if (!$result) {
                return redirect()->route('frontend.courses.index')
                    ->with('error', 'পেমেন্ট ভেরিফিকেশন ব্যর্থ।');
            }

            if (!in_array($result['status'] ?? '', ['COMPLETED', 'SUCCESS', 'PENDING'], true)) {
                return redirect()->route('frontend.courses.index')
                    ->with('error', 'পেমেন্ট সম্পন্ন হয়নি।');
            }

            $meta = is_string($result['metadata']) ? json_decode($result['metadata'], true) : $result['metadata'];
            if (($meta['type'] ?? '') !== 'course_enrollment') {
                return redirect()->route('frontend.courses.index')
                    ->with('error', 'অবৈধ পেমেন্ট।');
            }

            $enrollment = null;
            if (in_array($result['status'], ['COMPLETED', 'SUCCESS'], true)) {
                $enrollment = $this->enrollmentService->markPaid(
                    CourseEnrollment::findOrFail($meta['enrollment_id']),
                    $invoiceId
                );
            }

            if ($result['status'] === 'PENDING') {
                return redirect()->route('user.courses.index')
                    ->with('warning', 'পেমেন্ট pending — admin approve হলে কোর্স unlock হবে।');
            }

            if (!$enrollment) {
                return redirect()->route('frontend.courses.index')
                    ->with('error', 'Enrollment প্রসেস করা যায়নি।');
            }

            Auth::loginUsingId($enrollment->user_id);

            return redirect()->route('user.courses.learn', $enrollment->course)
                ->with('success', 'পেমেন্ট সফল! কোর্স শুরু করুন।');
        } catch (\Throwable $e) {
            Log::error('Course payment success error', ['error' => $e->getMessage()]);

            return redirect()->route('frontend.courses.index')
                ->with('error', 'পেমেন্ট প্রসেস করতে সমস্যা হয়েছে।');
        }
    }

    public function paymentCancel(Course $course)
    {
        return redirect()->route('frontend.courses.show', $course)
            ->with('error', 'পেমেন্ট বাতিল হয়েছে।');
    }

    public function paymentWebhook(Request $request, CreativePayService $pay)
    {
        if (!$pay->validateWebhookRequest($request)) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $data = $request->all();
        $status = strtoupper((string) ($data['status'] ?? ''));
        $isSuccess = in_array($status, ['COMPLETED', 'SUCCESS'], true);
        $meta = is_string($data['metadata'] ?? null) ? json_decode($data['metadata'], true) : ($data['metadata'] ?? []);

        if (($meta['type'] ?? '') === 'course_enrollment') {
            $this->enrollmentService->processWebhookMeta($meta, $data['invoice_id'] ?? null, $isSuccess);
        }

        return response()->json(['message' => 'OK']);
    }
}
