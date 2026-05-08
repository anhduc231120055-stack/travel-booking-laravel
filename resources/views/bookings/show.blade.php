<x-app-layout>
    <x-slot name="header">
        <div class="page-toolbar">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.24em] text-emerald-600">My booking</p>
                <h2 class="mt-1 text-xl font-semibold leading-tight text-slate-900">
                    Chi tiet booking #{{ $booking->id }}
                </h2>
            </div>
            <a href="{{ route('bookings.index') }}" class="cta-secondary !px-4 !py-2.5">
                Quay lai danh sach
            </a>
        </div>
    </x-slot>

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

        $journeySteps = [
            ['label' => 'Booking', 'note' => $booking->status, 'done' => in_array($booking->status, ['PENDING', 'CONFIRMED', 'COMPLETED'])],
            ['label' => 'Payment', 'note' => $booking->payment?->status ?? 'Chua tao', 'done' => (bool) $booking->payment],
            ['label' => 'Review', 'note' => $booking->review?->status ?? 'Chua co', 'done' => (bool) $booking->review],
        ];
    @endphp

    <div class="py-8">
        <div class="mx-auto grid max-w-7xl gap-6 px-4 sm:px-6 lg:grid-cols-[1.1fr_0.9fr] lg:px-8">
            <section class="surface-card p-5 sm:p-6">
                @if (session('status'))
                    <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">
                    <div>
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="soft-badge">{{ $booking->tour->location }}</span>
                            <span class="status-chip {{ $bookingStatusClass }}">{{ $booking->status }}</span>
                        </div>
                        <h1 class="mt-4 text-3xl font-semibold leading-tight text-slate-950 sm:text-4xl">
                            {{ $booking->tour->title }}
                        </h1>
                        <p class="mt-3 max-w-3xl text-sm leading-7 text-slate-600">
                            {{ $booking->tour->tagline ?: 'Theo doi booking, payment demo va review trong cung mot luong nghiep vu.' }}
                        </p>
                    </div>

                    <div class="muted-panel min-w-[210px]">
                        <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Tong thanh toan</p>
                        <p class="mt-2 text-2xl font-semibold text-slate-950">
                            {{ number_format((float) $booking->total_price, 0, ',', '.') }} VND
                        </p>
                    </div>
                </div>

                <div class="mt-6 grid gap-4 sm:grid-cols-3">
                    <div class="muted-panel">
                        <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Ngay di</p>
                        <p class="mt-2 text-lg font-semibold text-slate-900">{{ $booking->travel_date?->format('d/m/Y') }}</p>
                    </div>
                    <div class="muted-panel">
                        <p class="text-xs uppercase tracking-[0.2em] text-slate-400">So khach</p>
                        <p class="mt-2 text-lg font-semibold text-slate-900">{{ $booking->number_of_people }} hanh khach</p>
                    </div>
                    <div class="muted-panel">
                        <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Payment</p>
                        <p class="mt-2">
                            <span class="status-chip {{ $paymentStatusClass }}">{{ $booking->payment?->status ?? 'CHUA TAO' }}</span>
                        </p>
                    </div>
                </div>

                <div class="mt-8 rounded-[28px] border border-slate-200 bg-white p-5">
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.24em] text-emerald-600">Journey status</p>
                            <h3 class="mt-1 text-xl font-semibold text-slate-950">Tien do xu ly booking</h3>
                        </div>
                        <p class="text-sm text-slate-500">Booking -> Payment -> Review</p>
                    </div>

                    <div class="mt-5 grid gap-3 md:grid-cols-3">
                        @foreach ($journeySteps as $index => $step)
                            <div class="timeline-step {{ $step['done'] ? 'timeline-step-active' : 'timeline-step-waiting' }}">
                                <span class="timeline-dot {{ $step['done'] ? 'timeline-dot-active' : '' }}">{{ $index + 1 }}</span>
                                <div>
                                    <p class="font-semibold text-slate-900">{{ $step['label'] }}</p>
                                    <p class="mt-0.5 text-xs uppercase tracking-[0.16em] text-slate-500">{{ $step['note'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="mt-8">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.24em] text-emerald-600">Passengers</p>
                            <h3 class="mt-1 text-xl font-semibold text-slate-950">Danh sach hanh khach</h3>
                        </div>
                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                            {{ $booking->customers->count() }} nguoi
                        </span>
                    </div>

                    <div class="mt-4 grid gap-4">
                        @foreach ($booking->customers as $customer)
                            <div class="rounded-[24px] border border-slate-200 bg-white p-4">
                                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-slate-100 text-sm font-semibold text-slate-700">
                                            {{ Str::of($customer->full_name)->explode(' ')->map(fn ($part) => Str::substr($part, 0, 1))->take(2)->join('') }}
                                        </span>
                                        <div>
                                            <p class="font-semibold text-slate-950">{{ $customer->full_name }}</p>
                                            <p class="mt-1 text-sm text-slate-500">{{ $customer->gender ?: 'Chua cap nhat gioi tinh' }}</p>
                                        </div>
                                    </div>
                                    <div class="text-sm text-slate-600">
                                        {{ $customer->date_of_birth?->format('d/m/Y') ?: 'Chua co ngay sinh' }}
                                    </div>
                                </div>
                                @if ($customer->passport)
                                    <p class="mt-3 rounded-2xl bg-slate-50 px-4 py-3 text-sm text-slate-600">
                                        Passport / CCCD: <span class="font-medium text-slate-900">{{ $customer->passport }}</span>
                                    </p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <aside class="space-y-6">
                <div class="surface-card p-5 sm:p-6">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.24em] text-emerald-600">Payment demo</p>
                            <h3 class="mt-2 text-2xl font-semibold text-slate-950">
                                {{ $booking->payment ? 'Thong tin thanh toan' : 'Tao payment demo' }}
                            </h3>
                        </div>
                        <span class="status-chip {{ $paymentStatusClass }}">{{ $booking->payment?->status ?? 'CHUA TAO' }}</span>
                    </div>

                    @if ($booking->payment)
                        <dl class="mt-5 grid gap-3 text-sm text-slate-600">
                            <div class="muted-panel">
                                <dt class="text-slate-400">Ma giao dich</dt>
                                <dd class="mt-1 font-medium text-slate-900">{{ $booking->payment->transaction_code }}</dd>
                            </div>
                            <div class="grid gap-3 sm:grid-cols-2">
                                <div class="muted-panel">
                                    <dt class="text-slate-400">Phuong thuc</dt>
                                    <dd class="mt-1 font-medium text-slate-900">{{ $booking->payment->method }}</dd>
                                </div>
                                <div class="muted-panel">
                                    <dt class="text-slate-400">So tien</dt>
                                    <dd class="mt-1 font-medium text-slate-900">{{ number_format((float) $booking->payment->amount, 0, ',', '.') }} VND</dd>
                                </div>
                            </div>
                            <div class="muted-panel">
                                <dt class="text-slate-400">Thoi gian xac nhan</dt>
                                <dd class="mt-1 font-medium text-slate-900">{{ $booking->payment->paid_at?->format('d/m/Y H:i') ?: 'Chua duoc admin xac nhan' }}</dd>
                            </div>
                        </dl>
                    @else
                        <p class="mt-3 text-sm leading-7 text-slate-600">
                            Tao payment demo de admin co the xac nhan va chuyen booking sang CONFIRMED.
                        </p>
                    @endif

                    @if ($booking->status === 'PENDING')
                        @error('payment')
                            <p class="mt-4 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">{{ $message }}</p>
                        @enderror

                        <form method="POST" action="{{ route('payments.store', $booking) }}" class="mt-6 space-y-4">
                            @csrf
                            <div>
                                <label for="method" class="text-sm font-medium text-slate-700">Phuong thuc thanh toan</label>
                                <select id="method" name="method" class="field-control" required>
                                    <option value="">Chon phuong thuc</option>
                                    @foreach (\App\Models\Payment::METHODS as $method)
                                        <option value="{{ $method }}" @selected(old('method', $booking->payment?->method) === $method)>{{ $method }}</option>
                                    @endforeach
                                </select>
                                @error('method')
                                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="muted-panel text-sm text-slate-600">
                                So tien can thanh toan:
                                <span class="font-semibold text-slate-900">{{ number_format((float) $booking->total_price, 0, ',', '.') }} VND</span>
                            </div>

                            <button type="submit" class="cta-primary w-full !rounded-2xl !py-3.5">
                                {{ $booking->payment ? 'Cap nhat payment demo' : 'Tao payment demo' }}
                            </button>
                        </form>
                    @endif
                </div>

                <div class="surface-card p-5 sm:p-6">
                    <p class="text-xs font-semibold uppercase tracking-[0.24em] text-emerald-600">Tour info</p>
                    <h3 class="mt-2 text-2xl font-semibold text-slate-950">Thong tin khoi hanh</h3>
                    <dl class="mt-5 grid gap-3 text-sm text-slate-600">
                        <div class="muted-panel">
                            <dt class="text-slate-400">Phuong tien</dt>
                            <dd class="mt-1 font-medium text-slate-900">{{ $booking->tour->transport ?: 'Cap nhat sau' }}</dd>
                        </div>
                        <div class="muted-panel">
                            <dt class="text-slate-400">Diem hen</dt>
                            <dd class="mt-1 font-medium text-slate-900">{{ $booking->tour->meeting_point ?: 'Cap nhat sau' }}</dd>
                        </div>
                        <div class="muted-panel">
                            <dt class="text-slate-400">Lich khoi hanh</dt>
                            <dd class="mt-1 font-medium text-slate-900">{{ $booking->tour->departure_schedule ?: 'Cap nhat sau' }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="surface-card p-5 sm:p-6">
                    <p class="text-xs font-semibold uppercase tracking-[0.24em] text-emerald-600">Review</p>

                    @if ($booking->review)
                        <div class="mt-2 flex items-center justify-between gap-4">
                            <h3 class="text-2xl font-semibold text-slate-950">{{ $booking->review->status }}</h3>
                            <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">{{ $booking->review->rating }}/5</span>
                        </div>
                        <p class="mt-4 rounded-[22px] bg-slate-50 p-4 text-sm leading-7 text-slate-700">{{ $booking->review->comment }}</p>
                    @elseif ($booking->status === 'COMPLETED')
                        @error('review')
                            <p class="mt-4 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">{{ $message }}</p>
                        @enderror

                        <h3 class="mt-2 text-2xl font-semibold text-slate-950">Gui review cho chuyen di</h3>
                        <p class="mt-3 text-sm leading-7 text-slate-600">Booking da hoan thanh, ban co the danh gia tour ngay tai day.</p>

                        <form method="POST" action="{{ route('reviews.store', $booking) }}" class="mt-6 space-y-4">
                            @csrf
                            <div>
                                <label for="rating" class="text-sm font-medium text-slate-700">So sao</label>
                                <select id="rating" name="rating" class="field-control" required>
                                    <option value="">Chon so sao</option>
                                    @for ($star = 5; $star >= 1; $star--)
                                        <option value="{{ $star }}" @selected(old('rating') == $star)>{{ $star }}/5</option>
                                    @endfor
                                </select>
                                @error('rating')
                                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="comment" class="text-sm font-medium text-slate-700">Nhan xet</label>
                                <textarea id="comment" name="comment" rows="5" class="field-control" placeholder="Chia se cam nhan cua ban ve tour nay..." required>{{ old('comment') }}</textarea>
                                @error('comment')
                                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <button type="submit" class="cta-primary w-full !rounded-2xl !py-3.5">
                                Gui review
                            </button>
                        </form>
                    @else
                        <h3 class="mt-2 text-2xl font-semibold text-slate-950">Chua mo review</h3>
                        <p class="mt-3 text-sm leading-7 text-slate-600">Review chi mo khi booking da o trang thai COMPLETED.</p>
                    @endif
                </div>
            </aside>
        </div>
    </div>
</x-app-layout>
