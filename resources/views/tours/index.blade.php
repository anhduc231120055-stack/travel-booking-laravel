<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Danh sach tour</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="public-shell text-slate-900">
    <header class="border-b border-white/70 bg-white/75 backdrop-blur">
        <div class="public-container flex items-center justify-between py-5">
            <a href="{{ route('home') }}" class="text-lg font-semibold tracking-[0.24em] text-slate-950">ADN TRAVEL</a>
            <nav class="flex items-center gap-3 text-sm">
                <a href="{{ route('home') }}" class="hidden text-slate-600 transition hover:text-slate-950 sm:inline">Trang chu</a>
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="cta-secondary !px-4 !py-2.5">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="cta-secondary !px-4 !py-2.5">Dang nhap</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="public-container py-10 lg:py-14">
        <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="section-kicker">Open Tours</p>
                <h1 class="mt-2 text-4xl font-semibold leading-tight text-slate-950 sm:text-5xl">Chon mot hanh trinh phu hop va dat tour nhanh hon.</h1>
                <p class="mt-4 max-w-3xl text-base leading-7 text-slate-600">Trang nay uu tien kha nang doc nhanh: filter o tren, gia va thoi luong nam tren card, CTA ro rang, va chi hien thi nhung tour co the demo ngay trong he thong.</p>
            </div>
            <div class="rounded-[24px] border border-emerald-100 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-900 shadow-[0_20px_45px_-32px_rgba(5,150,105,0.55)]">
                {{ $tours->total() }} tour tim thay
            </div>
        </div>

        <form method="GET" action="{{ route('tours.index') }}" class="glass-panel mt-8 grid gap-4 p-5 md:grid-cols-[1.2fr_1fr_auto]">
            <div>
                <label for="search" class="text-sm font-medium text-slate-700">Tim theo ten hoac tagline</label>
                <input id="search" name="search" type="text" value="{{ $filters['search'] }}" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3.5 focus:border-emerald-500 focus:outline-none focus:ring-emerald-500" placeholder="Da Nang, Phu Quoc..." />
            </div>
            <div>
                <label for="location" class="text-sm font-medium text-slate-700">Dia diem</label>
                <input id="location" name="location" type="text" value="{{ $filters['location'] }}" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3.5 focus:border-emerald-500 focus:outline-none focus:ring-emerald-500" placeholder="Da Lat, Ha Long..." />
            </div>
            <div class="flex items-end gap-3">
                <button type="submit" class="cta-primary w-full !rounded-2xl !py-3.5">Loc tour</button>
            </div>
        </form>

        <div class="mt-8 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($tours as $tour)
                <article class="overflow-hidden rounded-[30px] border border-slate-200 bg-white shadow-[0_24px_54px_-34px_rgba(15,23,42,0.35)] transition duration-300 hover:-translate-y-1 hover:shadow-[0_28px_64px_-32px_rgba(15,23,42,0.42)]">
                    <div class="bg-[radial-gradient(circle_at_top_left,_rgba(16,185,129,0.22),_transparent_30%),linear-gradient(145deg,_#ffffff,_#f0fdf4_52%,_#ecfeff)] px-6 py-5">
                        <div class="flex items-center justify-between gap-4">
                            <span class="rounded-full bg-emerald-600 px-3 py-1 text-xs font-semibold uppercase tracking-[0.18em] text-white">{{ $tour->badge ?: 'Tour' }}</span>
                            <span class="rounded-full border border-slate-200 bg-white/80 px-3 py-1 text-xs font-medium text-slate-600">{{ $tour->max_people }} khach</span>
                        </div>
                        <p class="mt-12 text-sm uppercase tracking-[0.25em] text-emerald-700">{{ $tour->location }}</p>
                        <h2 class="mt-2 text-2xl font-semibold leading-tight text-slate-950">{{ $tour->title }}</h2>
                        <p class="mt-3 min-h-[48px] text-sm leading-6 text-slate-600">{{ $tour->tagline ?: 'Lich trinh du lich da duoc chuan bi san.' }}</p>
                    </div>
                    <div class="p-6">
                        <div class="grid gap-3 text-sm text-slate-600 sm:grid-cols-2">
                            <div>
                                <p class="text-slate-400">Thoi luong</p>
                                <p class="mt-1 font-medium text-slate-900">{{ $tour->duration_text ?: $tour->duration . ' ngay' }}</p>
                            </div>
                            <div>
                                <p class="text-slate-400">Phuong tien</p>
                                <p class="mt-1 font-medium text-slate-900">{{ $tour->transport ?: 'Cap nhat sau' }}</p>
                            </div>
                        </div>
                        <p class="mt-4 min-h-[72px] text-sm leading-7 text-slate-600">{{ \Illuminate\Support\Str::limit($tour->description, 130) }}</p>
                        <div class="mt-6 flex items-center justify-between">
                            <div>
                                <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Gia tu</p>
                                <p class="mt-1 text-2xl font-semibold text-slate-900">{{ number_format((float) $tour->price, 0, ',', '.') }} VND</p>
                            </div>
                            <a href="{{ route('tours.show', $tour->slug) }}" class="cta-primary !px-4 !py-2.5">Xem chi tiet</a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="glass-panel p-10 text-slate-600 md:col-span-2 xl:col-span-3">
                    Chua tim thay tour phu hop voi bo loc hien tai.
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $tours->links() }}
        </div>
    </main>
</body>
</html>
