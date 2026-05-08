<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto space-y-6 sm:px-6 lg:px-8">
            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-4">
                <div class="surface-card p-6">
                    <p class="text-sm text-slate-500">Tours</p>
                    <h3 class="mt-2 text-3xl font-semibold text-slate-900">{{ $stats['tours'] }}</h3>
                    <p class="mt-2 text-sm text-slate-600">{{ $stats['activeTours'] }} tour dang ACTIVE</p>
                </div>
                <div class="surface-card p-6">
                    <p class="text-sm text-slate-500">Users</p>
                    <h3 class="mt-2 text-3xl font-semibold text-slate-900">{{ $stats['users'] }}</h3>
                    <p class="mt-2 text-sm text-slate-600">{{ $stats['admins'] }} tai khoan admin/staff</p>
                </div>
                <div class="surface-card p-6">
                    <p class="text-sm text-slate-500">Bookings</p>
                    <h3 class="mt-2 text-3xl font-semibold text-slate-900">{{ $stats['bookings'] }}</h3>
                    <p class="mt-2 text-sm text-slate-600">{{ $stats['pendingBookings'] }} booking dang PENDING</p>
                </div>
                <div class="surface-card p-6">
                    <p class="text-sm text-slate-500">Operations</p>
                    <h3 class="mt-2 text-3xl font-semibold text-slate-900">{{ $stats['paymentsPending'] }}</h3>
                    <p class="mt-2 text-sm text-slate-600">{{ $stats['reviewsVisible'] }} review dang hien</p>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-[0.95fr_1.05fr]">
                <div class="overflow-hidden rounded-[30px] bg-[linear-gradient(135deg,_#051f1a,_#0f4a3d_55%,_#0f172a)] shadow-[0_30px_70px_-35px_rgba(15,23,42,0.55)]">
                    <div class="p-6 text-white">
                    <p class="text-sm uppercase tracking-[0.24em] text-emerald-200">Control center</p>
                    <h3 class="mt-3 text-2xl font-semibold">{{ auth()->user()->name }}</h3>
                    <p class="mt-2 text-sm text-slate-200">Vai tro hien tai: {{ auth()->user()->role }}. Tu day, ban co the di nhanh den tung module de cap nhat nghiep vu khi demo.</p>

                    <div class="mt-6 grid gap-3">
                        <a href="{{ route('admin.tours.index') }}" class="cta-emerald">
                            Quan ly tours
                        </a>
                        <a href="{{ route('admin.bookings.index') }}" class="cta-secondary-dark">
                            Quan ly bookings
                        </a>
                        <a href="{{ route('admin.payments.index') }}" class="cta-secondary-dark">
                            Quan ly payments
                        </a>
                        <a href="{{ route('admin.reviews.index') }}" class="cta-secondary-dark">
                            Quan ly reviews
                        </a>
                        <a href="{{ route('admin.users.index') }}" class="cta-secondary-dark">
                            Quan ly users
                        </a>
                    </div>
                    </div>
                </div>

                <div class="surface-card p-6">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm text-slate-500">Recent bookings</p>
                            <h3 class="mt-2 text-xl font-semibold text-slate-900">Booking moi nhat</h3>
                        </div>
                        <a href="{{ route('admin.bookings.index') }}" class="text-sm text-slate-500 hover:text-slate-900">Xem tat ca</a>
                    </div>

                    <div class="mt-5 space-y-4">
                        @forelse ($recentBookings as $booking)
                            <div class="rounded-[24px] border border-slate-200/80 bg-slate-50/70 p-4">
                                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                    <div>
                                        <p class="font-semibold text-slate-900">{{ $booking->tour->title }}</p>
                                        <p class="mt-1 text-sm text-slate-500">{{ $booking->user->name }} | {{ $booking->travel_date?->format('d/m/Y') }}</p>
                                    </div>
                                    <span class="rounded-full px-3 py-1 text-xs font-medium {{ match ($booking->status) {
                                        'CONFIRMED' => 'bg-sky-100 text-sky-800',
                                        'COMPLETED' => 'bg-emerald-100 text-emerald-800',
                                        'CANCELLED' => 'bg-rose-100 text-rose-800',
                                        default => 'bg-amber-100 text-amber-800',
                                    } }}">
                                        {{ $booking->status }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">Chua co booking nao.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="surface-card p-6">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-sm text-slate-500">Recent payments</p>
                        <h3 class="mt-2 text-xl font-semibold text-slate-900">Giao dich gan day</h3>
                    </div>
                    <a href="{{ route('admin.payments.index') }}" class="text-sm text-slate-500 hover:text-slate-900">Xem tat ca</a>
                </div>

                <div class="mt-5 overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr class="text-left text-sm text-slate-500">
                                <th class="px-4 py-3 font-medium">Ma GD</th>
                                <th class="px-4 py-3 font-medium">Khach hang</th>
                                <th class="px-4 py-3 font-medium">Tour</th>
                                <th class="px-4 py-3 font-medium">So tien</th>
                                <th class="px-4 py-3 font-medium">Trang thai</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($recentPayments as $payment)
                                <tr class="text-sm text-slate-700">
                                    <td class="px-4 py-3">{{ $payment->transaction_code ?: 'Chua co ma' }}</td>
                                    <td class="px-4 py-3">{{ $payment->booking->user->name }}</td>
                                    <td class="px-4 py-3">{{ $payment->booking->tour->title }}</td>
                                    <td class="px-4 py-3">{{ number_format((float) $payment->amount, 0, ',', '.') }} VND</td>
                                    <td class="px-4 py-3">{{ $payment->status }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-6 text-sm text-slate-500">Chua co payment nao.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
