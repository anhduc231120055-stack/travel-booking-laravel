<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PaymentController extends Controller
{
    /**
     * Display a listing of payments for admins.
     */
    public function index(Request $request): View
    {
        $status = trim((string) $request->string('status'));
        $search = trim((string) $request->string('search'));

        $payments = Payment::query()
            ->with(['booking.user', 'booking.tour'])
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($nested) use ($search) {
                    $nested
                        ->where('transaction_code', 'like', "%{$search}%")
                        ->orWhere('method', 'like', "%{$search}%")
                        ->orWhereHas('booking.user', fn ($userQuery) => $userQuery->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('booking.tour', fn ($tourQuery) => $tourQuery->where('title', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.payments.index', [
            'payments' => $payments,
            'filters' => [
                'status' => $status,
                'search' => $search,
            ],
        ]);
    }

    /**
     * Update the specified payment and sync the related booking status.
     */
    public function update(Request $request, Payment $payment): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['PAID', 'REJECTED'])],
        ]);

        DB::transaction(function () use ($payment, $validated) {
            $payment->update([
                'status' => $validated['status'],
                'paid_at' => $validated['status'] === 'PAID' ? now() : null,
            ]);

            $payment->booking()->update([
                'status' => $validated['status'] === 'PAID' ? 'CONFIRMED' : 'PENDING',
            ]);
        });

        return redirect()
            ->route('admin.payments.index')
            ->with('status', 'Payment da duoc cap nhat.');
    }
}
