<?php

use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\NewsController;
use App\Http\Controllers\Front\ProgrammeController;
use App\Http\Controllers\Front\EnquiryController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Piphan Rose — Public Website Routes
|--------------------------------------------------------------------------
*/

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// Academics / Programmes
Route::get('/academics', [ProgrammeController::class, 'index'])->name('programmes.index');
Route::get('/academics/{slug}', [ProgrammeController::class, 'show'])->name('programmes.show');

// News & Blog
Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/{slug}', [NewsController::class, 'show'])->name('news.show');

// Contact / Enquiry form submission
Route::post('/enquiries', [EnquiryController::class, 'store'])->name('enquiries.store');

// Static/CMS pages (catch-all for Twill-managed pages)
Route::get('/{slug}', function (string $slug) {
    $page = \App\Models\Page::published()
        ->whereHas('slugs', fn($q) => $q->where('slug', $slug)->where('active', true))
        ->firstOrFail();
    return view('front.pages.page', ['page' => $page]);
})->name('pages.show');
