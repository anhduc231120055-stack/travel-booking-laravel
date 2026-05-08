<?php

namespace App\Http\Controllers;

use App\Models\Tour;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TourController extends Controller
{
    /**
     * Display a listing of tours.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('search'));
        $location = trim((string) $request->string('location'));

        $tours = Tour::query()
            ->active()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($nested) use ($search) {
                    $nested
                        ->where('title', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%")
                        ->orWhere('tagline', 'like', "%{$search}%");
                });
            })
            ->when($location !== '', function ($query) use ($location) {
                $query->where('location', 'like', "%{$location}%");
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('tours.index', [
            'tours' => $tours,
            'filters' => [
                'search' => $search,
                'location' => $location,
            ],
        ]);
    }

    /**
     * Display the specified tour.
     */
    public function show(string $slug): View
    {
        $tour = Tour::query()
            ->active()
            ->where('slug', $slug)
            ->firstOrFail();

        return view('tours.show', [
            'tour' => $tour,
            'relatedTours' => Tour::query()
                ->active()
                ->whereKeyNot($tour->id)
                ->where('location', $tour->location)
                ->latest()
                ->take(3)
                ->get(),
        ]);
    }
}
