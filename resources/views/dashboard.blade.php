<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('User Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid gap-6 lg:grid-cols-[1.05fr_0.95fr]">
                <div class="overflow-hidden rounded-[30px] bg-[linear-gradient(135deg,_#03241c,_#0f3d30_55%,_#0f172a)] shadow-[0_30px_70px_-35px_rgba(15,23,42,0.55)]">
                    <div class="p-8 text-white">
                        <p class="text-sm uppercase tracking-[0.28em] text-emerald-200">User Space</p>
                        <h3 class="mt-4 text-3xl font-semibold">Xin chao, {{ auth()->user()->name }}</h3>
                        <p class="mt-4 max-w-xl text-sm leading-7 text-slate-200">Ban da dang nhap voi vai tro {{ auth()->user()->role }}. Tu dashboard nay, ban co the theo doi trang thai booking, tao payment demo, va gui review sau khi chuyen di da hoan tat.</p>
                        <div class="mt-8 flex flex-wrap gap-3">
                            <a href="{{ route('tours.index') }}" class="cta-emerald">Dat them tour</a>
                            <a href="{{ route('bookings.index') }}" class="cta-secondary-dark">Xem my bookings</a>
                        </div>
                    </div>
                </div>
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-1">
                    <div class="surface-card p-6">
                        <p class="text-sm uppercase tracking-[0.2em] text-slate-400">User flow</p>
                        <h3 class="mt-3 text-xl font-semibold text-slate-900">Booking -> Payment -> Review</h3>
                        <p class="mt-3 text-sm leading-7 text-slate-600">Neu booking dang PENDING, ban co the tao payment demo. Khi admin xac nhan, booking se sang CONFIRMED. Sau khi booking COMPLETED, form review se mo.</p>
                    </div>
                    <div class="surface-card p-6">
                        <p class="text-sm uppercase tracking-[0.2em] text-slate-400">Muc tieu nhanh</p>
                        <ul class="mt-4 space-y-3 text-sm leading-7 text-slate-600">
                            <li>Theo doi tat ca booking da tao trong mot noi.</li>
                            <li>Demonstrate payment demo va review flow ro rang khi thuyet trinh.</li>
                            <li>Di chuyen nhanh sang danh sach tours de tao booking moi.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
