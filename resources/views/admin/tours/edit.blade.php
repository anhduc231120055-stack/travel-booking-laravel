<x-app-layout>
    <x-slot name="header">
        <div class="page-toolbar">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.24em] text-emerald-600">Tour catalog</p>
                <h2 class="mt-1 text-xl font-semibold leading-tight text-slate-900">
                    Chinh sua tour
                </h2>
            </div>
            <a href="{{ route('admin.tours.index') }}" class="cta-secondary !px-4 !py-2.5">
                Ve danh sach tour
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <div class="surface-card p-5 sm:p-6">
                <form method="POST" action="{{ route('admin.tours.update', $tour) }}">
                    @csrf
                    @method('PUT')
                    @include('admin.tours._form', ['tour' => $tour])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
