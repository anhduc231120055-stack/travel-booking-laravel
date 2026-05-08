<x-app-layout>
    <x-slot name="header">
        <div class="page-toolbar">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.24em] text-emerald-600">Admin center</p>
                <h2 class="mt-1 text-xl font-semibold leading-tight text-slate-900">
                    Quan ly review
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
                <form method="GET" action="{{ route('admin.reviews.index') }}" class="grid gap-4 lg:grid-cols-[1.2fr_0.8fr_auto]">
                    <div>
                        <label for="search" class="text-sm font-medium text-slate-700">Tim kiem</label>
                        <input id="search" name="search" type="text" value="{{ $filters['search'] }}" class="field-control" placeholder="Ten user, ten tour, noi dung..." />
                    </div>
                    <div>
                        <label for="status" class="text-sm font-medium text-slate-700">Trang thai</label>
                        <select id="status" name="status" class="field-control">
                            <option value="">Tat ca trang thai</option>
                            <option value="APPROVED" @selected($filters['status'] === 'APPROVED')>APPROVED</option>
                            <option value="HIDDEN" @selected($filters['status'] === 'HIDDEN')>HIDDEN</option>
                        </select>
                    </div>
                    <div class="flex items-end gap-3">
                        <button type="submit" class="cta-primary w-full !rounded-2xl !py-3 lg:w-auto">
                            Loc
                        </button>
                        @if ($filters['search'] || $filters['status'])
                            <a href="{{ route('admin.reviews.index') }}" class="cta-secondary hidden !rounded-2xl !py-3 sm:inline-flex">
                                Xoa loc
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.24em] text-emerald-600">Review queue</p>
                    <h3 class="mt-1 text-2xl font-semibold text-slate-950">Danh gia cua khach hang</h3>
                </div>
                <p class="text-sm text-slate-500">{{ $reviews->total() }} review trong he thong</p>
            </div>

            <div class="grid gap-5">
                @forelse ($reviews as $review)
                    @php
                        $reviewStatusClass = match ($review->status) {
                            'APPROVED' => 'bg-emerald-100 text-emerald-800',
                            'HIDDEN' => 'bg-slate-200 text-slate-700',
                            default => 'bg-amber-100 text-amber-800',
                        };
                    @endphp

                    <article class="admin-item-card">
                        <div class="flex flex-col gap-5 xl:flex-row xl:items-start xl:justify-between">
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-3">
                                    <span class="soft-badge">{{ $review->tour->location }}</span>
                                    <span class="status-chip {{ $reviewStatusClass }}">{{ $review->status }}</span>
                                    <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">{{ $review->rating }}/5</span>
                                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">Booking #{{ $review->booking_id }}</span>
                                </div>

                                <h3 class="mt-3 text-2xl font-semibold leading-tight text-slate-950">{{ $review->tour->title }}</h3>
                                <p class="mt-2 text-sm text-slate-500">
                                    {{ $review->user->name }} - {{ $review->created_at?->format('d/m/Y H:i') }}
                                </p>

                                <div class="mt-5 rounded-[24px] border border-slate-200 bg-slate-50/80 p-5">
                                    <p class="text-sm leading-7 text-slate-700">{{ $review->comment }}</p>
                                </div>
                            </div>

                            <div class="rounded-[24px] border border-slate-200 bg-slate-50/80 p-4 xl:w-[260px]">
                                <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Kiem duyet</p>
                                <p class="mt-2 text-sm leading-6 text-slate-600">Review APPROVED se duoc hien o khu vuc public.</p>

                                <div class="mt-4 grid gap-3">
                                    <form method="POST" action="{{ route('admin.reviews.update', $review) }}">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="APPROVED" />
                                        <button type="submit" class="w-full rounded-2xl bg-emerald-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-emerald-700">
                                            Hien review
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('admin.reviews.update', $review) }}">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="HIDDEN" />
                                        <button type="submit" class="w-full rounded-2xl bg-slate-700 px-4 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">
                                            An review
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="empty-state">
                        <span class="icon-bubble">R</span>
                        <h3 class="mt-4 text-xl font-semibold text-slate-950">Chua co review phu hop</h3>
                        <p class="mt-2 text-sm text-slate-500">Review se xuat hien khi booking da COMPLETED va user gui danh gia.</p>
                        @if ($filters['search'] || $filters['status'])
                            <a href="{{ route('admin.reviews.index') }}" class="cta-secondary mt-5 !rounded-2xl !py-2.5">
                                Xoa bo loc
                            </a>
                        @endif
                    </div>
                @endforelse
            </div>

            {{ $reviews->links() }}
        </div>
    </div>
</x-app-layout>
