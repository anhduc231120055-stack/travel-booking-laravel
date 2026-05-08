<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Tour;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Display the authenticated user's bookings.
     */
    public function index(Request $request): View
    {
        $bookings = $request->user()
            ->bookings()
            ->with(['tour', 'customers'])
            ->latest()
            ->paginate(10);

        return view('bookings.index', [
            'bookings' => $bookings,
        ]);
    }

    /**
     * Store a newly created booking.
     */
    public function store(Request $request, Tour $tour): RedirectResponse
    {
        $maxGuests = max(1, min($tour->max_people, 3));
        $customers = collect($request->input('customers', []))
            ->filter(function ($customer) {
                if (! is_array($customer)) {
                    return false;
                }

                return collect($customer)->filter(fn ($value) => filled($value))->isNotEmpty();
            })
            ->values()
            ->all();

        $validated = validator([
            'travel_date' => $request->input('travel_date'),
            'number_of_people' => $request->input('number_of_people'),
            'customers' => $customers,
        ], [
            'travel_date' => ['required', 'date', 'after_or_equal:today'],
            'number_of_people' => ['required', 'integer', 'min:1', 'max:'.$maxGuests],
            'customers' => ['required', 'array', 'min:1'],
            'customers.*.full_name' => ['required', 'string', 'max:255'],
            'customers.*.gender' => ['nullable', Rule::in(['MALE', 'FEMALE', 'OTHER'])],
            'customers.*.date_of_birth' => ['nullable', 'date', 'before:today'],
            'customers.*.passport' => ['nullable', 'string', 'max:50'],
        ], [
            'travel_date.required' => 'Vui long chon ngay khoi hanh.',
            'travel_date.date' => 'Ngay khoi hanh khong hop le.',
            'travel_date.after_or_equal' => 'Ngay khoi hanh phai tu hom nay tro di.',
            'number_of_people.required' => 'Vui long nhap so nguoi.',
            'number_of_people.integer' => 'So nguoi phai la so nguyen.',
            'number_of_people.min' => 'Booking can it nhat 1 hanh khach.',
            'number_of_people.max' => "Tour nay chi ho tro toi da {$maxGuests} hanh khach cho moi booking.",
            'customers.required' => 'Vui long nhap thong tin hanh khach.',
            'customers.array' => 'Danh sach hanh khach khong hop le.',
            'customers.min' => 'Vui long nhap it nhat 1 hanh khach.',
            'customers.*.full_name.required' => 'Vui long nhap ho ten cho tung hanh khach.',
            'customers.*.full_name.string' => 'Ho ten hanh khach khong hop le.',
            'customers.*.full_name.max' => 'Ho ten hanh khach khong duoc vuot qua 255 ky tu.',
            'customers.*.gender.in' => 'Gioi tinh chi duoc chon MALE, FEMALE hoac OTHER.',
            'customers.*.date_of_birth.date' => 'Ngay sinh hanh khach khong hop le.',
            'customers.*.date_of_birth.before' => 'Ngay sinh hanh khach phai nho hon ngay hien tai.',
            'customers.*.passport.string' => 'Passport / CCCD khong hop le.',
            'customers.*.passport.max' => 'Passport / CCCD khong duoc vuot qua 50 ky tu.',
        ])->validate();

        if (count($validated['customers']) !== (int) $validated['number_of_people']) {
            return back()
                ->withErrors([
                    'customers' => 'So hanh khach phai khop voi so nguoi trong booking.',
                ])
                ->withInput();
        }

        $booking = DB::transaction(function () use ($request, $tour, $validated) {
            $booking = Booking::query()->create([
                'user_id' => $request->user()->id,
                'tour_id' => $tour->id,
                'travel_date' => $validated['travel_date'],
                'number_of_people' => $validated['number_of_people'],
                'total_price' => $tour->price * $validated['number_of_people'],
                'status' => 'PENDING',
            ]);

            foreach ($validated['customers'] as $customer) {
                $booking->customers()->create($customer);
            }

            return $booking;
        });

        return redirect()
            ->route('bookings.show', $booking)
            ->with('status', 'Booking da duoc tao. Buoc tiep theo se la payment demo.');
    }

    /**
     * Display the specified booking.
     */
    public function show(Request $request, Booking $booking): View
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        $booking->load(['tour', 'customers', 'payment', 'review']);

        return view('bookings.show', [
            'booking' => $booking,
        ]);
    }
}
