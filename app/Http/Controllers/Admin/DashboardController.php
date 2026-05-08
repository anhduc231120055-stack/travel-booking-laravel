<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Review;
use App\Models\Tour;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'tours' => Tour::query()->count(),
                'activeTours' => Tour::query()->where('status', 'ACTIVE')->count(),
                'users' => User::query()->where('role', 'USER')->count(),
                'admins' => User::query()->whereIn('role', ['ADMIN', 'STAFF'])->count(),
                'bookings' => Booking::query()->count(),
                'pendingBookings' => Booking::query()->where('status', 'PENDING')->count(),
                'paymentsPending' => Payment::query()->where('status', 'PENDING')->count(),
                'reviewsVisible' => Review::query()->where('status', 'APPROVED')->count(),
            ],
            'recentBookings' => Booking::query()
                ->with(['user', 'tour'])
                ->latest()
                ->take(5)
                ->get(),
            'recentPayments' => Payment::query()
                ->with(['booking.user', 'booking.tour'])
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }
}
