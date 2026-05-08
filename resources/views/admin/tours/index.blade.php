<x-app-layout>
    <x-slot name="header">
        <div class="page-toolbar">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.24em] text-emerald-600">Admin center</p>
                <h2 class="mt-1 text-xl font-semibold leading-tight text-slate-900">
                    Quan ly tour
                </h2>
            </div>
            <a href="{{ route('admin.tours.create') }}" class="cta-primary !px-4 !py-2.5">
                Tao tour moi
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
                <form method="GET" action="{{ route('admin.tours.index') }}" class="grid gap-4 lg:grid-cols-[1.2fr_0.8fr_auto]">
                    <div>
                        <label for="search" class="text-sm font-medium text-slate-700">Tim kiem</label>
                        <input id="search" name="search" type="text" value="{{ $filters['search'] }}" class="field-control" placeholder="Ten tour, dia diem..." />
                    </div>
                    <div>
                        <label for="status" class="text-sm font-medium text-slate-700">Trang thai</label>
                        <select id="status" name="status" class="field-control">
                            <option value="">Tat ca trang thai</option>
                            <option value="ACTIVE" @selected($filters['status'] === 'ACTIVE')>ACTIVE</option>
                            <option value="DRAFT" @selected($filters['status'] === 'DRAFT')>DRAFT</option>
                        </select>
                    </div>
                    <div class="flex items-end gap-3">
                        <button type="submit" class="cta-primary w-full !rounded-2xl !py-3 lg:w-auto">
                            Loc
                        </button>
                        @if ($filters['search'] || $filters['status'])
                            <a href="{{ route('admin.tours.index') }}" class="cta-secondary hidden !rounded-2xl !py-3 sm:inline-flex">
                                Xoa loc
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.24em] text-emerald-600">Tour catalog</p>
                    <h3 class="mt-1 text-2xl font-semibold text-slate-950">Danh sach tour dang quan ly</h3>
                </div>
                <p class="text-sm text-slate-500">{{ $tours->total() }} tour trong he thong</p>
            </div>

            <div class="grid gap-5">
                @forelse ($tours as $tour)
                    @php
                        $tourStatusClass = $tour->status === 'ACTIVE'
                            ? 'bg-emerald-100 text-emerald-800'
                            : 'bg-amber-100 text-amber-800';
                    @endphp

                    <article class="admin-item-card">
                        <div class="flex flex-col gap-5 xl:flex-row xl:items-start xl:justify-between">
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-3">
                                    <span class="soft-badge">{{ $tour->location }}</span>
                                    <span class="status-chip {{ $tourStatusClass }}">{{ $tour->status }}</span>
                                    @if ($tour->badge)
                                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">{{ $tour->badge }}</span>
                                    @endif
                                </div>

                                <h3 class="mt-3 text-2xl font-semibold leading-tight text-slate-950">{{ $tour->title }}</h3>
                                <p class="mt-2 max-w-3xl text-sm leading-7 text-slate-600">
                                    {{ $tour->tagline ?: Str::limit($tour->description ?: 'Chua co mo ta ngan cho tour nay.', 150) }}
                                </p>

                                <div class="mt-5 grid gap-3 text-sm sm:grid-cols-2 xl:grid-cols-4">
                                    <div class="muted-panel">
                                        <p class="text-slate-400">Gia</p>
                                        <p class="mt-1 font-semibold text-slate-900">{{ number_format((float) $tour->price, 0, ',', '.') }} VND</p>
                                    </div>
                                    <div class="muted-panel">
                                        <p class="text-slate-400">Thoi luong</p>
                                        <p class="mt-1 font-semibold text-slate-900">{{ $tour->duration_text ?: $tour->duration . ' ngay' }}</p>
                                    </div>
                                    <div class="muted-panel">
                                        <p class="text-slate-400">Suc chua</p>
                                        <p class="mt-1 font-semibold text-slate-900">{{ $tour->max_people }} khach</p>
                                    </div>
                                    <div class="muted-panel">
                                        <p class="text-slate-400">Cap nhat</p>
                                        <p class="mt-1 font-semibold text-slate-900">{{ $tour->updated_at?->format('d/m/Y H:i') }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-[24px] border border-slate-200 bg-slate-50/80 p-4 xl:w-[280px]">
                                <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Hanh dong</p>
                                <p class="mt-2 text-sm leading-6 text-slate-600">Xem public page, sua noi dung hoac xoa tour khoi catalog.</p>

                                <div class="mt-4 grid gap-3">
                                    <a href="{{ route('tours.show', $tour->slug) }}" class="cta-secondary w-full !rounded-2xl !py-3">
                                        Xem public
                                    </a>
                                    <a href="{{ route('admin.tours.edit', $tour) }}" class="cta-primary w-full !rounded-2xl !py-3">
                                        Sua tour
                                    </a>
                                    <form method="POST" action="{{ route('admin.tours.destroy', $tour) }}" onsubmit="return confirm('Ban chac chan muon xoa tour nay?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-full rounded-2xl bg-rose-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-rose-700">
                                            Xoa tour
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="empty-state">
                        <span class="icon-bubble">T</span>
                        <h3 class="mt-4 text-xl font-semibold text-slate-950">Chua co tour phu hop</h3>
                        <p class="mt-2 text-sm text-slate-500">Tao tour moi hoac xoa bo loc de xem lai catalog.</p>
                        <div class="mt-5 flex flex-wrap justify-center gap-3">
                            <a href="{{ route('admin.tours.create') }}" class="cta-primary !rounded-2xl !py-2.5">
                                Tao tour moi
                            </a>
                            @if ($filters['search'] || $filters['status'])
                                <a href="{{ route('admin.tours.index') }}" class="cta-secondary !rounded-2xl !py-2.5">
                                    Xoa bo loc
                                </a>
                            @endif
                        </div>
                    </div>
                @endforelse
            </div>

            {{ $tours->links() }}
        </div>
    </div>
</x-app-layout>
