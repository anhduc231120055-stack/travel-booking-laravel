<x-app-layout>
    <x-slot name="header">
        <div class="page-toolbar">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.24em] text-emerald-600">Admin center</p>
                <h2 class="mt-1 text-xl font-semibold leading-tight text-slate-900">
                    Quan ly user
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
                <form method="GET" action="{{ route('admin.users.index') }}" class="grid gap-4 lg:grid-cols-[1.2fr_0.8fr_auto]">
                    <div>
                        <label for="search" class="text-sm font-medium text-slate-700">Tim kiem</label>
                        <input id="search" name="search" type="text" value="{{ $filters['search'] }}" class="field-control" placeholder="Ten, email, so dien thoai..." />
                    </div>
                    <div>
                        <label for="role" class="text-sm font-medium text-slate-700">Vai tro</label>
                        <select id="role" name="role" class="field-control">
                            <option value="">Tat ca vai tro</option>
                            <option value="USER" @selected($filters['role'] === 'USER')>USER</option>
                            <option value="STAFF" @selected($filters['role'] === 'STAFF')>STAFF</option>
                            <option value="ADMIN" @selected($filters['role'] === 'ADMIN')>ADMIN</option>
                        </select>
                    </div>
                    <div class="flex items-end gap-3">
                        <button type="submit" class="cta-primary w-full !rounded-2xl !py-3 lg:w-auto">
                            Loc
                        </button>
                        @if ($filters['search'] || $filters['role'])
                            <a href="{{ route('admin.users.index') }}" class="cta-secondary hidden !rounded-2xl !py-3 sm:inline-flex">
                                Xoa loc
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.24em] text-emerald-600">User directory</p>
                    <h3 class="mt-1 text-2xl font-semibold text-slate-950">Tai khoan trong he thong</h3>
                </div>
                <p class="text-sm text-slate-500">{{ $users->total() }} user trong he thong</p>
            </div>

            <div class="grid gap-5">
                @forelse ($users as $user)
                    @php
                        $roleClass = match ($user->role) {
                            'ADMIN' => 'bg-rose-100 text-rose-800',
                            'STAFF' => 'bg-sky-100 text-sky-800',
                            default => 'bg-emerald-100 text-emerald-800',
                        };
                    @endphp

                    <article class="admin-item-card">
                        <div class="flex flex-col gap-5 xl:flex-row xl:items-start xl:justify-between">
                            <div class="min-w-0 flex-1">
                                <div class="flex items-start gap-4">
                                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-[22px] bg-emerald-100 text-sm font-bold uppercase tracking-[0.16em] text-emerald-700">
                                        {{ Str::of($user->name)->explode(' ')->map(fn ($part) => Str::substr($part, 0, 1))->take(2)->join('') }}
                                    </span>
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-3">
                                            <span class="status-chip {{ $roleClass }}">{{ $user->role }}</span>
                                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">User #{{ $user->id }}</span>
                                        </div>
                                        <h3 class="mt-3 text-2xl font-semibold leading-tight text-slate-950">{{ $user->name }}</h3>
                                        <p class="mt-2 text-sm text-slate-500">{{ $user->email }}</p>
                                    </div>
                                </div>

                                <div class="mt-5 grid gap-3 text-sm sm:grid-cols-2 xl:grid-cols-4">
                                    <div class="muted-panel">
                                        <p class="text-slate-400">Phone</p>
                                        <p class="mt-1 font-semibold text-slate-900">{{ $user->phone ?: 'Chua co' }}</p>
                                    </div>
                                    <div class="muted-panel">
                                        <p class="text-slate-400">Bookings</p>
                                        <p class="mt-1 font-semibold text-slate-900">{{ $user->bookings_count }}</p>
                                    </div>
                                    <div class="muted-panel">
                                        <p class="text-slate-400">Reviews</p>
                                        <p class="mt-1 font-semibold text-slate-900">{{ $user->reviews_count }}</p>
                                    </div>
                                    <div class="muted-panel">
                                        <p class="text-slate-400">Ngay tao</p>
                                        <p class="mt-1 font-semibold text-slate-900">{{ $user->created_at?->format('d/m/Y') }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-[24px] border border-slate-200 bg-slate-50/80 p-4 xl:w-[280px]">
                                <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Phan quyen</p>
                                <p class="mt-2 text-sm leading-6 text-slate-600">Cap nhat role de mo khoa cac chuc nang admin/staff.</p>

                                <form method="POST" action="{{ route('admin.users.update', $user) }}" class="mt-4 space-y-3">
                                    @csrf
                                    @method('PUT')
                                    <select name="role" class="field-control !mt-0">
                                        <option value="USER" @selected($user->role === 'USER')>USER</option>
                                        <option value="STAFF" @selected($user->role === 'STAFF')>STAFF</option>
                                        <option value="ADMIN" @selected($user->role === 'ADMIN')>ADMIN</option>
                                    </select>
                                    <button type="submit" class="cta-primary w-full !rounded-2xl !py-3">
                                        Luu vai tro
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="empty-state">
                        <span class="icon-bubble">U</span>
                        <h3 class="mt-4 text-xl font-semibold text-slate-950">Chua co user phu hop</h3>
                        <p class="mt-2 text-sm text-slate-500">Thu doi tu khoa tim kiem hoac xoa bo loc vai tro.</p>
                        @if ($filters['search'] || $filters['role'])
                            <a href="{{ route('admin.users.index') }}" class="cta-secondary mt-5 !rounded-2xl !py-2.5">
                                Xoa bo loc
                            </a>
                        @endif
                    </div>
                @endforelse
            </div>

            {{ $users->links() }}
        </div>
    </div>
</x-app-layout>
