<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReviewController extends Controller
{
    /**
     * Store a new review for a completed booking.
     */
    public function store(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        if ($booking->status !== 'COMPLETED') {
            return back()->withErrors([
                'review' => 'Chi booking da COMPLETED moi duoc danh gia.',
            ]);
        }

        if ($booking->review()->exists()) {
            return back()->withErrors([
                'review' => 'Booking nay da co review.',
            ]);
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        $booking->review()->create([
            'user_id' => $request->user()->id,
            'tour_id' => $booking->tour_id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
            'status' => 'APPROVED',
        ]);

        return redirect()
            ->route('bookings.show', $booking)
            ->with('status', 'Review da duoc gui thanh cong.');
    }
}
