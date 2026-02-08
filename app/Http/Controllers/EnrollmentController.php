<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Services\BkashService;
use Inertia\Inertia;
use Illuminate\Support\Str;

class EnrollmentController extends Controller
{
    protected $bkash;

    public function __construct(BkashService $bkash)
    {
        $this->bkash = $bkash;
    }

    /**
     * Display the checkout page.
     */
    public function checkout()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $courseIds = array_keys($cart);
        $courses = Course::whereIn('id', $courseIds)->get();
        $total = $courses->sum('price');

        return Inertia::render('Student/Checkout', [
            'checkoutItems' => $courses,
            'total' => $total,
        ]);
    }

    /**
     * Initiate the enrollment/payment process.
     */
    public function enroll(Request $request)
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $courseIds = array_keys($cart);
        $courses = Course::whereIn('id', $courseIds)->get();
        $total = $courses->sum('price');

        // If total is 0, enroll directly (Free Courses)
        if ($total <= 0) {
            foreach ($courses as $course) {
                Enrollment::firstOrCreate([
                    'user_id' => \Illuminate\Support\Facades\Auth::id(),
                    'course_id' => $course->id,
                ], [
                    'amount_paid' => 0,
                    'status' => 'active',
                ]);
            }
            session()->forget('cart');
            return redirect()->route('dashboard')->with('success', 'Enrolled successfully!');
        }

        // Handle bKash Payment Initiation
        $invoiceNumber = 'INV-' . strtoupper(Str::random(10));
        $callbackUrl = route('bkash.callback');

        $paymentResponse = $this->bkash->createPayment($total, $invoiceNumber, $callbackUrl);

        if ($paymentResponse && isset($paymentResponse['bkashURL'])) {
            // Save pending payment record
            Payment::create([
                'user_id' => \Illuminate\Support\Facades\Auth::id(),
                'payment_id' => $paymentResponse['paymentID'],
                'amount' => $total,
                'status' => 'pending',
                'payload' => $paymentResponse,
            ]);

            return Inertia::location($paymentResponse['bkashURL']);
        }

        return redirect()->back()->with('error', 'Could not initiate payment. Please try again.');
    }

    /**
     * Handle bKash callback.
     */
    public function bkashCallback(Request $request)
    {
        $paymentID = $request->get('paymentID');
        $status = $request->get('status');

        $payment = Payment::where('payment_id', $paymentID)->firstOrFail();

        if ($status === 'success') {
            $executeResponse = $this->bkash->executePayment($paymentID);

            if ($executeResponse && isset($executeResponse['transactionStatus']) && $executeResponse['transactionStatus'] === 'Completed') {
                // Update payment record
                $payment->update([
                    'transaction_id' => $executeResponse['trxID'] ?? null,
                    'status' => 'success',
                    'payload' => is_array($payment->payload) ? array_merge($payment->payload, $executeResponse) : $executeResponse,
                ]);

                // Enroll user in courses
                $cart = session()->get('cart', []);
                $courseIds = array_keys($cart);
                $courses = Course::whereIn('id', $courseIds)->get();

                foreach ($courses as $course) {
                    Enrollment::firstOrCreate([
                        'user_id' => $payment->user_id,
                        'course_id' => $course->id,
                    ], [
                        'amount_paid' => $course->price,
                        'status' => 'active',
                    ]);
                }

                session()->forget('cart');
                return redirect()->route('dashboard')->with('success', 'Payment successful! Courses added to your library.');
            }
        }

        // Handle failure/cancellation
        $payment->update(['status' => $status]);
        return redirect()->route('cart.index')->with('error', 'Payment ' . $status);
    }
}
