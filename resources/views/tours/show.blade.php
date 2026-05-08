<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $tour->title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">
    <div class="public-shell-dark">
    <header class="border-b border-white/10 bg-slate-950/55 backdrop-blur">
        <div class="public-container flex items-center justify-between py-5">
            <a href="{{ route('home') }}" class="text-lg font-semibold tracking-[0.24em] text-emerald-300">ADN TRAVEL</a>
            <nav class="flex items-center gap-3 text-sm">
                <a href="{{ route('tours.index') }}" class="hidden text-slate-300 transition hover:text-white sm:inline">Tat ca tours</a>
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="cta-secondary-dark !px-4 !py-2.5">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="cta-secondary-dark !px-4 !py-2.5">Dang nhap</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="public-container py-10 lg:py-14">
        <div class="mb-8 flex flex-wrap items-center gap-3 text-sm text-slate-300">
            <a href="{{ route('home') }}" class="transition hover:text-white">Trang chu</a>
            <span>/</span>
            <a href="{{ route('tours.index') }}" class="transition hover:text-white">Tours</a>
            <span>/</span>
            <span class="text-white">{{ $tour->title }}</span>
        </div>
        <div class="grid gap-8 lg:grid-cols-[1.15fr_0.85fr]">
            <section class="glass-panel-dark p-8">
                <div class="flex flex-wrap items-center gap-3">
                    <span class="rounded-full border border-emerald-400/20 bg-emerald-400/10 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-emerald-200">{{ $tour->location }}</span>
                    <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-slate-200">{{ $tour->badge ?: 'Featured route' }}</span>
                </div>
                <h1 class="mt-5 max-w-4xl text-4xl font-semibold leading-tight text-white sm:text-5xl">{{ $tour->title }}</h1>
                <p class="mt-4 max-w-3xl text-lg leading-8 text-slate-300">{{ $tour->tagline ?: 'Hanh trinh du lich duoc trien khai tren nen Laravel-only.' }}</p>

                <div class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <div class="rounded-[24px] border border-white/10 bg-black/20 p-4">
                        <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Gia</p>
                        <p class="mt-2 text-xl font-semibold text-white">{{ number_format((float) $tour->price, 0, ',', '.') }} VND</p>
                    </div>
                    <div class="rounded-[24px] border border-white/10 bg-black/20 p-4">
                        <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Thoi luong</p>
                        <p class="mt-2 text-xl font-semibold text-white">{{ $tour->duration_text ?: $tour->duration . ' ngay' }}</p>
                    </div>
                    <div class="rounded-[24px] border border-white/10 bg-black/20 p-4">
                        <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Suc chua</p>
                        <p class="mt-2 text-xl font-semibold text-white">{{ $tour->max_people }} khach</p>
                    </div>
                    <div class="rounded-[24px] border border-white/10 bg-black/20 p-4">
                        <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Phuong tien</p>
                        <p class="mt-2 text-xl font-semibold text-white">{{ $tour->transport ?: 'Cap nhat sau' }}</p>
                    </div>
                </div>

                <div class="mt-8 grid gap-6 xl:grid-cols-[1.1fr_0.9fr]">
                    <div class="rounded-3xl bg-white/5 p-6">
                        <h2 class="text-2xl font-semibold text-white">Mo ta tour</h2>
                        <p class="mt-4 whitespace-pre-line text-slate-300 leading-8">{{ $tour->description ?: 'Noi dung chi tiet tour se duoc nhom bo sung tiep trong qua trinh hoan thien module.' }}</p>
                    </div>
                    <div class="rounded-3xl border border-white/10 bg-emerald-400/10 p-6">
                        <p class="section-kicker-dark">Ly do nen chon tour nay</p>
                        <ul class="mt-5 space-y-4 text-sm leading-7 text-slate-200">
                            <li>Thong tin khoi hanh, diem hen va phuong tien da duoc dua len ro rang ngay tren trang.</li>
                            <li>Booking, payment demo va review nam trong cung mot luong, rat hop de demo nghiep vu.</li>
                            <li>Admin co the theo doi toan bo booking va giao dich tu dashboard quan tri.</li>
                        </ul>
                    </div>
                </div>
            </section>

            <aside class="space-y-6">
                @if (session('status'))
                    <div class="rounded-[2rem] border border-emerald-400/20 bg-emerald-400/10 p-6 text-sm text-emerald-100 shadow-[0_20px_50px_-34px_rgba(16,185,129,0.55)]">
                        {{ session('status') }}
                    </div>
                @endif

                <div class="glass-panel-dark p-6">
                    <p class="section-kicker-dark">Thong tin khoi hanh</p>
                    <dl class="mt-5 space-y-4 text-sm">
                        <div>
                            <dt class="text-slate-400">Lich khoi hanh</dt>
                            <dd class="mt-1 font-medium text-white">{{ $tour->departure_schedule ?: 'Cap nhat sau' }}</dd>
                        </div>
                        <div>
                            <dt class="text-slate-400">Diem hen</dt>
                            <dd class="mt-1 font-medium text-white">{{ $tour->meeting_point ?: 'Cap nhat sau' }}</dd>
                        </div>
                        <div>
                            <dt class="text-slate-400">Ghi chu</dt>
                            <dd class="mt-1 font-medium text-white">{{ $tour->departure_note ?: 'Cap nhat sau' }}</dd>
                        </div>
                        <div>
                            <dt class="text-slate-400">Mua dep</dt>
                            <dd class="mt-1 font-medium text-white">{{ $tour->season ?: 'Quanh nam' }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="glass-panel-dark p-6">
                    <p class="section-kicker-dark">Dat tour</p>
                    <h2 class="mt-3 text-2xl font-semibold text-white">Hoan thanh booking ngay tren trang nay</h2>
                    <p class="mt-3 text-sm leading-7 text-slate-300">Booking moi duoc tao o trang thai PENDING. Sau do user se sang chi tiet booking de tao payment demo va theo doi toan bo trang thai cua chuyen di.</p>

                    @auth
                        @if (auth()->user()->isUser())
                            @if ($errors->any())
                                <div class="mt-4 rounded-2xl border border-rose-400/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-100">
                                    <p class="font-semibold">Vui long kiem tra lai cac thong tin sau:</p>
                                    <ul class="mt-2 list-disc space-y-1 pl-5 text-rose-100/90">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('bookings.store', $tour) }}" class="mt-6 space-y-4">
                                @csrf
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label for="travel_date" class="text-sm font-medium text-slate-200">Ngay khoi hanh</label>
                                        <input id="travel_date" name="travel_date" type="date" value="{{ old('travel_date') }}" class="dark-field-control" min="{{ now()->toDateString() }}" required />
                                        @error('travel_date')
                                            <p class="mt-2 text-sm text-rose-300">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="number_of_people" class="text-sm font-medium text-slate-200">So nguoi</label>
                                        <input id="number_of_people" name="number_of_people" type="number" value="{{ old('number_of_people', 1) }}" min="1" max="{{ min($tour->max_people, 3) }}" class="dark-field-control" required />
                                        @error('number_of_people')
                                            <p class="mt-2 text-sm text-rose-300">{{ $message }}</p>
                                        @enderror
                                        <p class="mt-2 text-xs text-slate-400">Toi da 3 hanh khach cho moi booking.</p>
                                    </div>
                                </div>

                                <div class="space-y-3 rounded-[24px] border border-white/10 bg-black/20 p-3 sm:p-4">
                                    <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                                        <h3 class="text-sm font-semibold uppercase tracking-[0.18em] text-emerald-200">Danh sach hanh khach</h3>
                                        <span class="text-xs text-slate-400">Nhap dung so nguoi da chon</span>
                                    </div>

                                    @for ($i = 0; $i < 3; $i++)
                                        <div class="grid gap-3 rounded-[22px] border border-white/10 bg-white/[0.03] p-3 sm:p-4">
                                            <div class="flex items-center justify-between gap-3">
                                                <p class="text-sm font-medium text-white">Hanh khach {{ $i + 1 }}</p>
                                                <span class="rounded-full bg-white/10 px-2.5 py-1 text-xs text-slate-300">#{{ $i + 1 }}</span>
                                            </div>
                                            <div>
                                                <input name="customers[{{ $i }}][full_name]" type="text" value="{{ old("customers.{$i}.full_name") }}" class="dark-field-control !mt-0" placeholder="Ho va ten" />
                                                @error("customers.{$i}.full_name")
                                                    <p class="mt-2 text-sm text-rose-300">{{ $message }}</p>
                                                @enderror
                                            </div>
                                            <div class="grid gap-3 sm:grid-cols-2">
                                                <div>
                                                    <select name="customers[{{ $i }}][gender]" class="dark-field-control !mt-0">
                                                        <option value="">Gioi tinh</option>
                                                        <option value="MALE" @selected(old("customers.{$i}.gender") === 'MALE')>MALE</option>
                                                        <option value="FEMALE" @selected(old("customers.{$i}.gender") === 'FEMALE')>FEMALE</option>
                                                        <option value="OTHER" @selected(old("customers.{$i}.gender") === 'OTHER')>OTHER</option>
                                                    </select>
                                                    @error("customers.{$i}.gender")
                                                        <p class="mt-2 text-sm text-rose-300">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                                <div>
                                                    <input name="customers[{{ $i }}][date_of_birth]" type="date" value="{{ old("customers.{$i}.date_of_birth") }}" class="dark-field-control !mt-0" />
                                                    @error("customers.{$i}.date_of_birth")
                                                        <p class="mt-2 text-sm text-rose-300">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div>
                                                <input name="customers[{{ $i }}][passport]" type="text" value="{{ old("customers.{$i}.passport") }}" class="dark-field-control !mt-0" placeholder="Passport / CCCD (neu co)" />
                                                @error("customers.{$i}.passport")
                                                    <p class="mt-2 text-sm text-rose-300">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div>
                                    @endfor

                                    @error('customers')
                                        <p class="text-sm text-rose-300">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="rounded-[24px] border border-white/10 bg-white/5 p-4 text-sm text-slate-300">
                                    <div class="flex items-center justify-between gap-4">
                                        <span>Gia tour / nguoi</span>
                                        <span class="font-semibold text-white">{{ number_format((float) $tour->price, 0, ',', '.') }} VND</span>
                                    </div>
                                </div>

                                <button type="submit" class="cta-emerald w-full !rounded-2xl !py-3.5">
                                    Tao booking PENDING
                                </button>
                            </form>
                        @else
                            <div class="mt-6 rounded-2xl border border-amber-400/20 bg-amber-400/10 p-4 text-sm text-amber-100">
                                Tai khoan admin/staff khong tao booking o giao dien public.
                            </div>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="cta-secondary-dark mt-6 w-full !rounded-2xl !py-3.5">
                            Dang nhap de dat tour
                        </a>
                    @endauth
                </div>
            </aside>
        </div>

        <section class="mt-12">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="section-kicker-dark">Related</p>
                    <h2 class="mt-2 text-3xl font-semibold text-white">Tour cung khu vuc</h2>
                </div>
                <a href="{{ route('tours.index') }}" class="text-sm text-emerald-200 hover:text-white">Quay lai danh sach</a>
            </div>

            <div class="mt-6 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                @forelse ($relatedTours as $relatedTour)
                    <article class="info-card-dark transition duration-300 hover:-translate-y-1">
                        <p class="text-sm uppercase tracking-[0.25em] text-emerald-300">{{ $relatedTour->location }}</p>
                        <h3 class="mt-3 text-2xl font-semibold text-white">{{ $relatedTour->title }}</h3>
                        <p class="mt-3 min-h-[72px] text-sm leading-7 text-slate-300">{{ \Illuminate\Support\Str::limit($relatedTour->description, 130) }}</p>
                        <div class="mt-5 flex items-center justify-between">
                            <span class="text-lg font-semibold text-white">{{ number_format((float) $relatedTour->price, 0, ',', '.') }} VND</span>
                            <a href="{{ route('tours.show', $relatedTour->slug) }}" class="cta-secondary-dark !px-4 !py-2.5">Xem tour</a>
                        </div>
                    </article>
                @empty
                    <div class="rounded-3xl border border-dashed border-white/10 bg-white/5 p-8 text-slate-300 md:col-span-2 xl:col-span-3">
                        Chua co them tour ACTIVE cung dia diem voi hanh trinh nay.
                    </div>
                @endforelse
            </div>
        </section>
    </main>
    </div>
</body>
</html>
