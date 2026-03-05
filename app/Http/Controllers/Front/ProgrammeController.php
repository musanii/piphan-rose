<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Programme;
use Illuminate\View\View;

class ProgrammeController extends Controller
{
    public function index(): View
    {
        $programmes = Programme::published()
            ->orderBy('position')
            ->get()
            ->groupBy('level');

        return view('front.pages.programmes', ['programmes' => $programmes]);
    }

    public function show(string $slug): View
    {
        $programme = Programme::published()
            ->whereHas('slugs', fn($q) => $q->where('slug', $slug)->where('active', true))
            ->firstOrFail();

        return view('front.pages.programme-single', ['programme' => $programme]);
    }
}
