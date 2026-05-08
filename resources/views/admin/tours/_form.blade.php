@php
    $isEdit = $tour->exists;
@endphp

<div class="space-y-6">
    <section class="rounded-[26px] border border-slate-200 bg-white p-5">
        <div class="mb-5">
            <p class="text-xs font-semibold uppercase tracking-[0.24em] text-emerald-600">Thong tin chinh</p>
            <h3 class="mt-1 text-xl font-semibold text-slate-950">Noi dung va gia tour</h3>
        </div>

        <div class="grid gap-5 md:grid-cols-2">
            <div class="md:col-span-2">
                <label for="title" class="text-sm font-medium text-slate-700">Ten tour</label>
                <input id="title" name="title" type="text" value="{{ old('title', $tour->title) }}" class="field-control" required />
                @error('title')
                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="md:col-span-2">
                <label for="description" class="text-sm font-medium text-slate-700">Mo ta</label>
                <textarea id="description" name="description" rows="5" class="field-control">{{ old('description', $tour->description) }}</textarea>
                @error('description')
                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="location" class="text-sm font-medium text-slate-700">Dia diem</label>
                <input id="location" name="location" type="text" value="{{ old('location', $tour->location) }}" class="field-control" required />
                @error('location')
                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="price" class="text-sm font-medium text-slate-700">Gia</label>
                <input id="price" name="price" type="number" min="0" step="0.01" value="{{ old('price', $tour->price) }}" class="field-control" required />
                @error('price')
                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="duration" class="text-sm font-medium text-slate-700">So ngay</label>
                <input id="duration" name="duration" type="number" min="1" value="{{ old('duration', $tour->duration ?: 1) }}" class="field-control" required />
                @error('duration')
                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="duration_text" class="text-sm font-medium text-slate-700">Mo ta thoi luong</label>
                <input id="duration_text" name="duration_text" type="text" value="{{ old('duration_text', $tour->duration_text) }}" class="field-control" placeholder="3 ngay 2 dem" />
                @error('duration_text')
                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="max_people" class="text-sm font-medium text-slate-700">So khach toi da</label>
                <input id="max_people" name="max_people" type="number" min="1" value="{{ old('max_people', $tour->max_people ?: 1) }}" class="field-control" required />
                @error('max_people')
                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="status" class="text-sm font-medium text-slate-700">Trang thai</label>
                <select id="status" name="status" class="field-control" required>
                    <option value="DRAFT" @selected(old('status', $tour->status) === 'DRAFT')>DRAFT</option>
                    <option value="ACTIVE" @selected(old('status', $tour->status) === 'ACTIVE')>ACTIVE</option>
                </select>
                @error('status')
                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </section>

    <section class="rounded-[26px] border border-slate-200 bg-white p-5">
        <div class="mb-5">
            <p class="text-xs font-semibold uppercase tracking-[0.24em] text-emerald-600">Public display</p>
            <h3 class="mt-1 text-xl font-semibold text-slate-950">Hinh anh va noi dung hien thi</h3>
        </div>

        <div class="grid gap-5 md:grid-cols-2">
            <div>
                <label for="image_url" class="text-sm font-medium text-slate-700">Image URL</label>
                <input id="image_url" name="image_url" type="url" value="{{ old('image_url', $tour->image_url) }}" class="field-control" />
                @error('image_url')
                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="badge" class="text-sm font-medium text-slate-700">Badge</label>
                <input id="badge" name="badge" type="text" value="{{ old('badge', $tour->badge) }}" class="field-control" />
                @error('badge')
                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="md:col-span-2">
                <label for="tagline" class="text-sm font-medium text-slate-700">Tagline</label>
                <input id="tagline" name="tagline" type="text" value="{{ old('tagline', $tour->tagline) }}" class="field-control" />
                @error('tagline')
                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="season" class="text-sm font-medium text-slate-700">Mua dep</label>
                <input id="season" name="season" type="text" value="{{ old('season', $tour->season) }}" class="field-control" />
                @error('season')
                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="transport" class="text-sm font-medium text-slate-700">Phuong tien</label>
                <input id="transport" name="transport" type="text" value="{{ old('transport', $tour->transport) }}" class="field-control" />
                @error('transport')
                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </section>

    <section class="rounded-[26px] border border-slate-200 bg-white p-5">
        <div class="mb-5">
            <p class="text-xs font-semibold uppercase tracking-[0.24em] text-emerald-600">Khoi hanh</p>
            <h3 class="mt-1 text-xl font-semibold text-slate-950">Lich trinh va diem hen</h3>
        </div>

        <div class="grid gap-5 md:grid-cols-2">
            <div>
                <label for="departure_schedule" class="text-sm font-medium text-slate-700">Lich khoi hanh</label>
                <input id="departure_schedule" name="departure_schedule" type="text" value="{{ old('departure_schedule', $tour->departure_schedule) }}" class="field-control" />
                @error('departure_schedule')
                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="meeting_point" class="text-sm font-medium text-slate-700">Diem hen</label>
                <input id="meeting_point" name="meeting_point" type="text" value="{{ old('meeting_point', $tour->meeting_point) }}" class="field-control" />
                @error('meeting_point')
                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="md:col-span-2">
                <label for="departure_note" class="text-sm font-medium text-slate-700">Ghi chu khoi hanh</label>
                <input id="departure_note" name="departure_note" type="text" value="{{ old('departure_note', $tour->departure_note) }}" class="field-control" />
                @error('departure_note')
                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </section>

    <section class="rounded-[26px] border border-slate-200 bg-white p-5">
        <div class="mb-5">
            <p class="text-xs font-semibold uppercase tracking-[0.24em] text-emerald-600">Curator</p>
            <h3 class="mt-1 text-xl font-semibold text-slate-950">Nguoi phu trach tour</h3>
        </div>

        <div class="grid gap-5 md:grid-cols-2">
            <div>
                <label for="curator_name" class="text-sm font-medium text-slate-700">Nguoi phu trach</label>
                <input id="curator_name" name="curator_name" type="text" value="{{ old('curator_name', $tour->curator_name) }}" class="field-control" />
                @error('curator_name')
                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="md:col-span-2">
                <label for="curator_note" class="text-sm font-medium text-slate-700">Curator note</label>
                <textarea id="curator_note" name="curator_note" rows="4" class="field-control">{{ old('curator_note', $tour->curator_note) }}</textarea>
                @error('curator_note')
                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </section>
</div>

<div class="mt-8 flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-end">
    <a href="{{ route('admin.tours.index') }}" class="cta-secondary w-full !rounded-2xl !py-3 sm:w-auto">
        Huy
    </a>
    <button type="submit" class="cta-primary w-full !rounded-2xl !py-3 sm:w-auto">
        {{ $isEdit ? 'Cap nhat tour' : 'Tao tour' }}
    </button>
</div>
