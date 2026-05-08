<x-app-layout>
    <x-slot name="header">
        <div class="page-toolbar">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.24em] text-emerald-600">Admin center</p>
                <h2 class="mt-1 text-xl font-semibold leading-tight text-slate-900">
                    Quan ly payment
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
                <form method="GET" action="{{ route('admin.payments.index') }}" class="grid gap-4 lg:grid-cols-[1.2fr_0.8fr_auto]">
                    <div>
                        <label for="search" class="text-sm font-medium text-slate-700">Tim kiem</label>
                        <input id="search" name="search" type="text" value="{{ $filters['search'] }}" class="field-control" placeholder="Ma giao dich, ten user, ten tour..." />
                    </div>
                    <div>
                        <label for="status" class="text-sm font-medium text-slate-700">Trang thai</label>
                        <select id="status" name="status" class="field-control">
                            <option value="">Tat ca trang thai</option>
                            <option value="PENDING" @selected($filters['status'] === 'PENDING')>PENDING</option>
                            <option value="PAID" @selected($filters['status'] === 'PAID')>PAID</option>
                            <option value="REJECTED" @selected($filters['status'] === 'REJECTED')>REJECTED</option>
                        </select>
                    </div>
                    <div class="flex items-end gap-3">
                        <button type="submit" class="cta-primary w-full !rounded-2xl !py-3 lg:w-auto">
                            Loc
                        </button>
                        @if ($filters['search'] || $filters['status'])
                            <a href="{{ route('admin.payments.index') }}" class="cta-secondary hidden !rounded-2xl !py-3 sm:inline-flex">
                                Xoa loc
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.24em] text-emerald-600">Payment queue</p>
                    <h3 class="mt-1 text-2xl font-semibold text-slate-950">Giao dich can xu ly</h3>
                </div>
                <p class="text-sm text-slate-500">{{ $payments->total() }} payment trong he thong</p>
            </div>

            <div class="grid gap-5">
                @forelse ($payments as $payment)
                    @php
                        $paymentStatusClass = match ($payment->status) {
                            'PAID' => 'bg-emerald-100 text-emerald-800',
                            'REJECTED' => 'bg-rose-100 text-rose-800',
                            default => 'bg-amber-100 text-amber-800',
                        };

                        $bookingStatusClass = match ($payment->booking->status) {
                            'CONFIRMED' => 'bg-sky-100 text-sky-800',
                            'COMPLETED' => 'bg-emerald-100 text-emerald-800',
                            'CANCELLED' => 'bg-rose-100 text-rose-800',
                            default => 'bg-amber-100 text-amber-800',
                        };
                    @endphp

                    <article class="admin-item-card">
                        <div class="flex flex-col gap-5 xl:flex-row xl:items-start xl:justify-between">
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-3">
                                    <span class="status-chip {{ $paymentStatusClass }}">{{ $payment->status }}</span>
                                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">{{ $payment->method }}</span>
                                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">Booking #{{ $payment->booking_id }}</span>
                                </div>

                                <h3 class="mt-3 text-2xl font-semibold leading-tight text-slate-950">
                                    {{ $payment->transaction_code ?: 'Chua co ma giao dich' }}
                                </h3>
                                <p class="mt-2 text-sm text-slate-500">
                                    {{ $payment->booking->user->name }} - {{ $payment->booking->user->email }}
                                </p>

                                <div class="mt-5 grid gap-3 text-sm sm:grid-cols-2 xl:grid-cols-4">
                                    <div class="muted-panel">
                                        <p class="text-slate-400">Tour</p>
                                        <p class="mt-1 font-semibold text-slate-900">{{ $payment->booking->tour->title }}</p>
                                    </div>
                                    <div class="muted-panel">
                                        <p class="text-slate-400">So tien</p>
                                        <p class="mt-1 font-semibold text-slate-900">{{ number_format((float) $payment->amount, 0, ',', '.') }} VND</p>
                                    </div>
                                    <div class="muted-panel">
                                        <p class="text-slate-400">Booking status</p>
                                        <p class="mt-2">
                                            <span class="status-chip {{ $bookingStatusClass }}">{{ $payment->booking->status }}</span>
                                        </p>
                                    </div>
                                    <div class="muted-panel">
                                        <p class="text-slate-400">Xac nhan luc</p>
                                        <p class="mt-1 font-semibold text-slate-900">{{ $payment->paid_at?->format('d/m/Y H:i') ?: 'Chua xac nhan' }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-[24px] border border-slate-200 bg-slate-50/80 p-4 xl:w-[280px]">
                                <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Xu ly payment</p>
                                <p class="mt-2 text-sm leading-6 text-slate-600">Xac nhan thanh toan se chuyen booking sang CONFIRMED.</p>

                                <div class="mt-4 grid gap-3">
                                    <form method="POST" action="{{ route('admin.payments.update', $payment) }}">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="PAID" />
                                        <button type="submit" class="w-full rounded-2xl bg-emerald-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-emerald-700">
                                            Xac nhan PAID
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.payments.update', $payment) }}">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="REJECTED" />
                                        <button type="submit" class="w-full rounded-2xl bg-rose-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-rose-700">
                                            Tu choi
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="empty-state">
                        <span class="icon-bubble">P</span>
                        <h3 class="mt-4 text-xl font-semibold text-slate-950">Chua co payment phu hop</h3>
                        <p class="mt-2 text-sm text-slate-500">Payment se xuat hien khi user tao thanh toan demo tu chi tiet booking.</p>
                        @if ($filters['search'] || $filters['status'])
                            <a href="{{ route('admin.payments.index') }}" class="cta-secondary mt-5 !rounded-2xl !py-2.5">
                                Xoa bo loc
                            </a>
                        @endif
                    </div>
                @endforelse
            </div>

            {{ $payments->links() }}
        </div>
    </div>
</x-app-layout>
