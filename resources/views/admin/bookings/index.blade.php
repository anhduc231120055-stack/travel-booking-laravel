<x-app-layout>
    <x-slot name="header">
        <div class="page-toolbar">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.24em] text-emerald-600">Admin center</p>
                <h2 class="mt-1 text-xl font-semibold leading-tight text-slate-900">
                    Quan ly booking
                </h2>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="cta-secondary !px-4 !py-2.5">
                Ve admin dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            <div class="filter-panel">
                <form method="GET" action="{{ route('admin.bookings.index') }}" class="grid gap-4 lg:grid-cols-[1.2fr_0.8fr_auto]">
                    <div>
                        <label for="search" class="text-sm font-medium text-slate-700">Tim kiem</label>
                        <input id="search" name="search" type="text" value="{{ $filters['search'] }}" class="field-control" placeholder="ID booking, ten user, ten tour..." />
                    </div>
                    <div>
                        <label for="status" class="text-sm font-medium text-slate-700">Trang thai</label>
                        <select id="status" name="status" class="field-control">
                            <option value="">Tat ca trang thai</option>
                            <option value="PENDING" @selected($filters['status'] === 'PENDING')>PENDING</option>
                            <option value="CONFIRMED" @selected($filters['status'] === 'CONFIRMED')>CONFIRMED</option>
                            <option value="COMPLETED" @selected($filters['status'] === 'COMPLETED')>COMPLETED</option>
                            <option value="CANCELLED" @selected($filters['status'] === 'CANCELLED')>CANCELLED</option>
                        </select>
                    </div>
                    <div class="flex items-end gap-3">
                        <button type="submit" class="cta-primary w-full !rounded-2xl !py-3 lg:w-auto">
                            Loc
                        </button>
                        @if ($filters['search'] || $filters['status'])
                            <a href="{{ route('admin.bookings.index') }}" class="cta-secondary hidden !rounded-2xl !py-3 sm:inline-flex">
                                Xoa loc
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.24em] text-emerald-600">Booking queue</p>
                    <h3 class="mt-1 text-2xl font-semibold text-slate-950">Danh sach can xu ly</h3>
                </div>
                <p class="text-sm text-slate-500">{{ $bookings->total() }} booking trong he thong</p>
            </div>

            <div class="grid gap-5">
                @forelse ($bookings as $booking)
                    @php
                        $bookingStatusClass = match ($booking->status) {
                            'CONFIRMED' => 'bg-sky-100 text-sky-800',
                            'COMPLETED' => 'bg-emerald-100 text-emerald-800',
                            'CANCELLED' => 'bg-rose-100 text-rose-800',
                            default => 'bg-amber-100 text-amber-800',
                        };

                        $paymentStatusClass = match ($booking->payment?->status) {
                            'PAID' => 'bg-emerald-100 text-emerald-800',
                            'REJECTED' => 'bg-rose-100 text-rose-800',
                            'PENDING' => 'bg-amber-100 text-amber-800',
                            default => 'bg-slate-100 text-slate-600',
                        };
                    @endphp

                    <article class="admin-item-card">
                        <div class="flex flex-col gap-5 xl:flex-row xl:items-start xl:justify-between">
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-3">
                                    <span class="soft-badge">{{ $booking->tour->location }}</span>
                                    <span class="status-chip {{ $bookingStatusClass }}">{{ $booking->status }}</span>
                                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">#{{ $booking->id }}</span>
                                </div>

                                <h3 class="mt-3 text-2xl font-semibold leading-tight text-slate-950">{{ $booking->tour->title }}</h3>
                                <p class="mt-2 text-sm text-slate-500">
                                    {{ $booking->user->name }} - {{ $booking->user->email }}
                                </p>

                                <div class="mt-5 grid gap-3 text-sm sm:grid-cols-2 xl:grid-cols-4">
                                    <div class="muted-panel">
                                        <p class="text-slate-400">Ngay di</p>
                                        <p class="mt-1 font-semibold text-slate-900">{{ $booking->travel_date?->format('d/m/Y') }}</p>
                                    </div>
                                    <div class="muted-panel">
                                        <p class="text-slate-400">So khach</p>
                                        <p class="mt-1 font-semibold text-slate-900">{{ $booking->number_of_people }}</p>
                                    </div>
                                    <div class="muted-panel">
                                        <p class="text-slate-400">Tong tien</p>
                                        <p class="mt-1 font-semibold text-slate-900">{{ number_format((float) $booking->total_price, 0, ',', '.') }} VND</p>
                                    </div>
                                    <div class="muted-panel">
                                        <p class="text-slate-400">Payment</p>
                                        <p class="mt-2">
                                            <span class="status-chip {{ $paymentStatusClass }}">{{ $booking->payment?->status ?? 'CHUA TAO' }}</span>
                                        </p>
                                    </div>
                                </div>

                                <div class="mt-4 flex flex-wrap gap-3 text-xs">
                                    <span class="rounded-full bg-slate-100 px-3 py-1 font-semibold text-slate-600">Review: {{ $booking->review?->status ?? 'CHUA CO' }}</span>
                                    <span class="rounded-full bg-slate-100 px-3 py-1 font-semibold text-slate-600">Tao luc: {{ $booking->created_at?->format('d/m/Y H:i') }}</span>
                                </div>
                            </div>

                            <div class="rounded-[24px] border border-slate-200 bg-slate-50/80 p-4 xl:w-[280px]">
                                <div class="flex items-center justify-between gap-3">
                                    <div>
                                        <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Cap nhat</p>
                                        <p class="mt-1 font-semibold text-slate-950">{{ $booking->status }}</p>
                                    </div>
                                    <span class="status-chip {{ $bookingStatusClass }}">{{ $booking->status }}</span>
                                </div>

                                <form method="POST" action="{{ route('admin.bookings.update', $booking) }}" class="mt-4 space-y-3">
                                    @csrf
                                    @method('PUT')
                                    <select name="status" class="field-control !mt-0">
                                        <option value="PENDING" @selected($booking->status === 'PENDING')>PENDING</option>
                                        <option value="CONFIRMED" @selected($booking->status === 'CONFIRMED')>CONFIRMED</option>
                                        <option value="COMPLETED" @selected($booking->status === 'COMPLETED')>COMPLETED</option>
                                        <option value="CANCELLED" @selected($booking->status === 'CANCELLED')>CANCELLED</option>
                                    </select>
                                    <button type="submit" class="cta-primary w-full !rounded-2xl !py-3">
                                        Luu trang thai
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="empty-state">
                        <span class="icon-bubble">B</span>
                        <h3 class="mt-4 text-xl font-semibold text-slate-950">Chua co booking phu hop</h3>
                        <p class="mt-2 text-sm text-slate-500">Thu doi bo loc hoac tao booking moi tu trang tour public.</p>
                        @if ($filters['search'] || $filters['status'])
                            <a href="{{ route('admin.bookings.index') }}" class="cta-secondary mt-5 !rounded-2xl !py-2.5">
                                Xoa bo loc
                            </a>
                        @endif
                    </div>
                @endforelse
            </div>

            {{ $bookings->links() }}
        </div>
    </div>
</x-app-layout>
