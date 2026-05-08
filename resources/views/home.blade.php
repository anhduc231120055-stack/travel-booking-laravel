<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ADN Travel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="public-shell text-slate-900">
    <div class="relative overflow-hidden">
        <div class="absolute inset-x-0 top-0 h-[540px] bg-[radial-gradient(circle_at_top_left,_rgba(16,185,129,0.18),_transparent_30%),radial-gradient(circle_at_top_right,_rgba(14,165,233,0.12),_transparent_24%)]"></div>
        <header class="relative border-b border-white/70 bg-white/70 backdrop-blur">
            <div class="public-container flex items-center justify-between py-5">
                <a href="{{ route('home') }}" class="text-lg font-semibold tracking-[0.24em] text-slate-950">ADN TRAVEL</a>
                <nav class="flex items-center gap-3 text-sm">
                    <a href="{{ route('tours.index') }}" class="hidden text-slate-600 transition hover:text-slate-950 sm:inline">Tours</a>
                    @auth
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="cta-secondary !px-4 !py-2.5">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="cta-secondary !px-4 !py-2.5">Dang nhap</a>
                    @endauth
                </nav>
            </div>
        </header>

        <main class="public-container relative py-12 lg:py-16">
            <section class="grid gap-10 lg:grid-cols-[1.18fr_0.82fr] lg:items-center">
                <div>
                    <span class="soft-badge">Laravel Tour Booking</span>
                    <h1 class="mt-6 max-w-4xl text-5xl font-semibold leading-[1.05] text-slate-950 sm:text-6xl">Dat tour tren mot giao dien sach se, nhanh, de demo va de mo rong.</h1>
                    <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-600">Phien ban Laravel-only nay da gom public site, auth, booking, payment demo, review va khu admin thanh mot he thong thong nhat. Muc tieu cua giao dien moi la de nhom demo truoc giang vien trong vai phut ma van nhin ra ro luong nghiep vu.</p>
                    <div class="mt-8 flex flex-wrap gap-4">
                        <a href="{{ route('tours.index') }}" class="cta-primary">Kham pha tours</a>
                        @auth
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.tours.index') : route('dashboard') }}" class="cta-secondary">Mo dashboard</a>
                        @else
                            <a href="{{ route('register') }}" class="cta-secondary">Tao tai khoan user</a>
                        @endauth
                    </div>
                    <div class="mt-8 grid max-w-2xl gap-4 sm:grid-cols-3">
                        <div class="metric-card">
                            <p class="text-xs uppercase tracking-[0.18em] text-slate-400">Tours active</p>
                            <p class="mt-2 text-3xl font-semibold text-slate-950">{{ $tourCount }}</p>
                        </div>
                        <div class="metric-card">
                            <p class="text-xs uppercase tracking-[0.18em] text-slate-400">User flow</p>
                            <p class="mt-2 text-lg font-semibold text-slate-950">Booking -> Payment</p>
                        </div>
                        <div class="metric-card">
                            <p class="text-xs uppercase tracking-[0.18em] text-slate-400">Stack</p>
                            <p class="mt-2 text-lg font-semibold text-slate-950">Laravel 12</p>
                        </div>
                    </div>
                </div>

                <div class="glass-panel p-6 sm:p-8">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="section-kicker">Experience Snapshot</p>
                            <h2 class="mt-3 text-3xl font-semibold text-slate-950">Nhung gi user se thuc hien trong buoi demo</h2>
                        </div>
                        <span class="soft-badge">Ready to demo</span>
                    </div>
                    <div class="mt-8 grid gap-4">
                        <div class="rounded-[24px] border border-emerald-100 bg-emerald-50/80 p-5">
                            <p class="text-sm font-semibold text-emerald-900">1. Chon tour va dat cho toi da 3 hanh khach</p>
                            <p class="mt-2 text-sm leading-6 text-emerald-800">Tour detail da co form booking, thong tin khoi hanh, gia, phuong tien va tong tam tinh ro rang.</p>
                        </div>
                        <div class="rounded-[24px] border border-sky-100 bg-sky-50/80 p-5">
                            <p class="text-sm font-semibold text-sky-900">2. Tao payment demo va chuyen booking sang confirmed</p>
                            <p class="mt-2 text-sm leading-6 text-sky-800">Admin co khu payment management rieng de xac nhan giao dich va cap nhat trang thai booking.</p>
                        </div>
                        <div class="rounded-[24px] border border-amber-100 bg-amber-50/80 p-5">
                            <p class="text-sm font-semibold text-amber-900">3. Hoan tat booking va gui review</p>
                            <p class="mt-2 text-sm leading-6 text-amber-800">Sau khi booking duoc chuyen sang completed, user co the danh gia tour va admin co the an/hien review.</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="mt-20">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="section-kicker">Featured Tours</p>
                        <h2 class="mt-2 text-3xl font-semibold text-slate-950 sm:text-4xl">Nhung hanh trinh noi bat de demo ngay</h2>
                    </div>
                    <a href="{{ route('tours.index') }}" class="text-sm font-semibold text-slate-600 transition hover:text-slate-950">Xem tat ca</a>
                </div>

                <div class="mt-8 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($featuredTours as $tour)
                        <article class="overflow-hidden rounded-[30px] border border-slate-200 bg-white shadow-[0_28px_60px_-34px_rgba(15,23,42,0.35)] transition duration-300 hover:-translate-y-1 hover:shadow-[0_32px_70px_-34px_rgba(15,23,42,0.45)]">
                            <div class="h-52 bg-[radial-gradient(circle_at_top_left,_rgba(16,185,129,0.30),_transparent_35%),linear-gradient(135deg,_#022c22,_#134e4a_48%,_#0f172a)] px-6 py-5">
                                <div class="flex items-start justify-between gap-4">
                                    <span class="rounded-full bg-white/15 px-3 py-1 text-xs uppercase tracking-[0.22em] text-white">{{ $tour->badge ?: 'Featured' }}</span>
                                    <span class="rounded-full border border-white/20 px-3 py-1 text-xs font-medium text-slate-100">{{ $tour->duration_text ?: $tour->duration . ' ngay' }}</span>
                                </div>
                                <div class="mt-14">
                                    <p class="text-sm uppercase tracking-[0.25em] text-emerald-100">{{ $tour->location }}</p>
                                    <h3 class="mt-3 text-2xl font-semibold leading-tight text-white">{{ $tour->title }}</h3>
                                </div>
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
                                        <p class="text-xs uppercase tracking-[0.18em] text-slate-400">Gia tu</p>
                                        <p class="mt-2 text-2xl font-semibold text-slate-950">{{ number_format((float) $tour->price, 0, ',', '.') }} VND</p>
                                    </div>
                                    <a href="{{ route('tours.show', $tour->slug) }}" class="cta-primary !px-4 !py-2.5">Chi tiet</a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        </main>
    </div>
</body>
</html>
