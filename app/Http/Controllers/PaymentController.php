<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PaymentController extends Controller
{
    /**
     * Store or update the payment demo for a booking.
     */
    public function store(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        if ($booking->status !== 'PENDING') {
            return back()->withErrors([
                'payment' => 'Chi booking PENDING moi tao hoac cap nhat payment demo.',
            ]);
        }

        $validated = $request->validate([
            'method' => ['required', Rule::in(Payment::METHODS)],
        ]);

        $payment = $booking->payment()->updateOrCreate(
            ['booking_id' => $booking->id],
            [
                'amount' => $booking->total_price,
                'method' => $validated['method'],
                'status' => 'PENDING',
                'transaction_code' => 'PAY-'.now()->format('YmdHis').'-'.$booking->id,
                'paid_at' => null,
            ]
        );

        return redirect()
            ->route('bookings.show', $booking)
            ->with('status', "Payment demo da duoc gui voi ma {$payment->transaction_code}. Cho admin xac nhan.");
    }
}
