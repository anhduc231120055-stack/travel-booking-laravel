<?php

namespace App\Http\Controllers;

use App\Models\Tour;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the public home page.
     */
    public function __invoke(): View
    {
        return view('home', [
            'featuredTours' => Tour::query()
                ->active()
                ->latest()
                ->take(3)
                ->get(),
            'tourCount' => Tour::query()->active()->count(),
        ]);
    }
}
