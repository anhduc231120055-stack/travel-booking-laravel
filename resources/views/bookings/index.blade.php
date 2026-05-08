<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('My Bookings') }}
            </h2>
            <a href="{{ route('tours.index') }}" class="rounded-full border border-slate-300 px-4 py-2 text-sm text-slate-700 hover:bg-slate-100">
                Dat them tour
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto space-y-6 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            <div class="overflow-hidden rounded-[30px] bg-[linear-gradient(135deg,_#052e25,_#065f46_45%,_#0f172a)] shadow-[0_30px_70px_-36px_rgba(15,23,42,0.5)]">
                <div class="p-8 text-white">
                    <p class="text-sm uppercase tracking-[0.28em] text-emerald-200">My Booking Hub</p>
                    <h3 class="mt-4 text-3xl font-semibold">Theo doi toan bo hanh trinh cua ban trong mot noi.</h3>
                    <p class="mt-4 max-w-3xl text-sm leading-7 text-slate-200">Moi booking se di qua cac trang thai ro rang: PENDING, CONFIRMED, COMPLETED, CANCELLED. Tu tung booking, ban co the tiep tuc thanh toan demo hoac gui review khi du dieu kien.</p>
                </div>
            </div>

            <div class="grid gap-6">
                @forelse ($bookings as $booking)
                    <article class="rounded-[30px] bg-white p-6 shadow-[0_24px_54px_-34px_rgba(15,23,42,0.28)]">
                        <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">
                            <div>
                                <p class="text-sm uppercase tracking-[0.2em] text-emerald-600">{{ $booking->tour->location }}</p>
                                <h3 class="mt-2 text-2xl font-semibold text-slate-900">{{ $booking->tour->title }}</h3>
                                <p class="mt-3 text-sm leading-7 text-slate-600">{{ $booking->tour->tagline ?: 'Theo doi booking, thanh toan demo va review tren cung mot hanh trinh.' }}</p>
                                <div class="mt-4 grid gap-3 text-sm text-slate-600 sm:grid-cols-3">
                                    <div>
                                        <p class="text-slate-400">Ngay di</p>
                                        <p class="mt-1 font-medium text-slate-900">{{ $booking->travel_date?->format('d/m/Y') }}</p>
                                    </div>
                                    <div>
                                        <p class="text-slate-400">So khach</p>
                                        <p class="mt-1 font-medium text-slate-900">{{ $booking->number_of_people }}</p>
                                    </div>
                                    <div>
                                        <p class="text-slate-400">Tong tien</p>
                                        <p class="mt-1 font-medium text-slate-900">{{ number_format((float) $booking->total_price, 0, ',', '.') }} VND</p>
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col items-start gap-3 lg:items-end">
                                <span class="status-chip {{ match ($booking->status) {
                                    'CONFIRMED' => 'bg-sky-100 text-sky-800',
                                    'COMPLETED' => 'bg-emerald-100 text-emerald-800',
                                    'CANCELLED' => 'bg-rose-100 text-rose-800',
                                    default => 'bg-amber-100 text-amber-800',
                                } }}">
                                    {{ $booking->status }}
                                </span>
                                <div class="flex flex-wrap items-center gap-3 text-xs text-slate-500">
                                    <span class="rounded-full bg-slate-100 px-3 py-1">Payment: {{ $booking->payment?->status ?? 'CHUA TAO' }}</span>
                                    <span class="rounded-full bg-slate-100 px-3 py-1">Review: {{ $booking->review?->status ?? 'CHUA CO' }}</span>
                                </div>
                                <a href="{{ route('bookings.show', $booking) }}" class="cta-primary !px-4 !py-2.5">
                                    Xem chi tiet
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="rounded-3xl bg-white p-10 text-center text-slate-500 shadow-sm">
                        Ban chua co booking nao. Hay bat dau tu danh sach tours.
                    </div>
                @endforelse
            </div>

            {{ $bookings->links() }}
        </div>
    </div>
</x-app-layout>
