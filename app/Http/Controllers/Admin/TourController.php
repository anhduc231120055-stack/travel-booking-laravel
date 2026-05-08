<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tour;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TourController extends Controller
{
    /**
     * Display a listing of tours for admins.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('search'));
        $status = trim((string) $request->string('status'));

        $tours = Tour::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($nested) use ($search) {
                    $nested
                        ->where('title', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%");
                });
            })
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.tours.index', [
            'tours' => $tours,
            'filters' => [
                'search' => $search,
                'status' => $status,
            ],
        ]);
    }

    /**
     * Show the form for creating a new tour.
     */
    public function create(): View
    {
        return view('admin.tours.create', [
            'tour' => new Tour([
                'status' => 'DRAFT',
            ]),
        ]);
    }

    /**
     * Store a newly created tour in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedData($request);
        $validated['slug'] = $this->uniqueSlug($validated['title']);
        $validated['created_by'] = $request->user()->id;

        Tour::create($validated);

        return redirect()
            ->route('admin.tours.index')
            ->with('status', 'Tour da duoc tao.');
    }

    /**
     * Show the form for editing the specified tour.
     */
    public function edit(Tour $tour): View
    {
        return view('admin.tours.edit', [
            'tour' => $tour,
        ]);
    }

    /**
     * Update the specified tour in storage.
     */
    public function update(Request $request, Tour $tour): RedirectResponse
    {
        $validated = $this->validatedData($request);

        if ($tour->title !== $validated['title']) {
            $validated['slug'] = $this->uniqueSlug($validated['title'], $tour->id);
        }

        $tour->update($validated);

        return redirect()
            ->route('admin.tours.index')
            ->with('status', 'Tour da duoc cap nhat.');
    }

    /**
     * Remove the specified tour from storage.
     */
    public function destroy(Tour $tour): RedirectResponse
    {
        $tour->delete();

        return redirect()
            ->route('admin.tours.index')
            ->with('status', 'Tour da duoc xoa.');
    }

    /**
     * Validate incoming tour data.
     *
     * @return array<string, mixed>
     */
    protected function validatedData(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'location' => ['required', 'string', 'max:255'],
            'duration' => ['required', 'integer', 'min:1'],
            'duration_text' => ['nullable', 'string', 'max:100'],
            'max_people' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'in:DRAFT,ACTIVE'],
            'image_url' => ['nullable', 'url', 'max:500'],
            'transport' => ['nullable', 'string', 'max:100'],
            'departure_note' => ['nullable', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'badge' => ['nullable', 'string', 'max:100'],
            'season' => ['nullable', 'string', 'max:100'],
            'departure_schedule' => ['nullable', 'string', 'max:255'],
            'meeting_point' => ['nullable', 'string', 'max:255'],
            'curator_note' => ['nullable', 'string'],
            'curator_name' => ['nullable', 'string', 'max:255'],
        ]);
    }

    protected function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug;
        $suffix = 1;

        while (
            Tour::query()
                ->when($ignoreId !== null, fn ($query) => $query->whereKeyNot($ignoreId))
                ->where('slug', $slug)
                ->exists()
        ) {
            $slug = "{$baseSlug}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }
}
