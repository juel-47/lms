<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Services\BkashService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class EnrollmentController extends Controller
{
    protected $bkashService;

    public function __construct(BkashService $bkashService)
    {
        $this->bkashService = $bkashService;
    }

    /**
     * Start the enrollment/checkout process.
     */
    public function enroll(Request $request, Course $course)
    {
        $user = Auth::user();

        // Check if already enrolled
        if ($user->hasEnrolled($course->id)) {
            return back()->with('error', 'You are already enrolled in this course.');
        }

        // Handle free courses
        if ($course->price <= 0) {
            Enrollment::create([
                'user_id' => $user->id,
                'course_id' => $course->id,
                'amount_paid' => 0,
                'instructor_revenue' => 0,
                'platform_revenue' => 0,
                'status' => 'completed',
            ]);

            return redirect()->route('dashboard')->with('success', 'You have successfully enrolled in the course.');
        }

        // Initiate bKash Payment for paid courses
        $invoiceNumber = 'INV-' . time() . '-' . $user->id;
        $callbackUrl = route('payment.bkash.callback');
        
        $payment = $this->bkashService->createPayment($course->price, $invoiceNumber, $callbackUrl);

        if ($payment && isset($payment['bkashURL'])) {
            // Store checkout intent in session or a temporary table if needed
            session(['checkout_course_id' => $course->id]);
            return Inertia::location($payment['bkashURL']);
        }

        return back()->with('error', 'bKash payment initiation failed. Please try again.');
    }

    /**
     * Handle bKash payment callback.
     */
    public function bkashCallback(Request $request)
    {
        $paymentId = $request->get('paymentID');
        $status = $request->get('status');

        if ($status !== 'success') {
            return redirect()->route('courses.index')->with('error', 'Payment was not successful.');
        }

        $execution = $this->bkashService->executePayment($paymentId);

        if ($execution && isset($execution['transactionStatus']) && $execution['transactionStatus'] === 'Completed') {
            $courseId = session('checkout_course_id');
            $course = Course::findOrFail($courseId);
            $user = Auth::user();

            // Calculate shares (e.g., 80% instructor, 20% platform)
            $instructorRevenue = $course->price * 0.8;
            $platformRevenue = $course->price * 0.2;

            Enrollment::create([
                'user_id' => $user->id,
                'course_id' => $course->id,
                'amount_paid' => $course->price,
                'instructor_revenue' => $instructorRevenue,
                'platform_revenue' => $platformRevenue,
                'status' => 'completed',
            ]);

            session()->forget('checkout_course_id');
            
            return redirect()->route('dashboard')->with('success', 'Enrollment successful! Welcome to the course.');
        }

        return redirect()->route('courses.index')->with('error', 'Execution of payment failed.');
    }
}
