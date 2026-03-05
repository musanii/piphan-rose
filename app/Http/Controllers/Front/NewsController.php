<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $query = News::published()->latest('published_at');

        if ($category = $request->get('category')) {
            $query->where('category', $category);
        }

        $news = $query->paginate(12);

        return view('front.pages.news', [
            'news'     => $news,
            'category' => $category,
        ]);
    }

    public function show(string $slug): View
    {
        $article = News::published()
            ->whereHas('slugs', fn($q) => $q->where('slug', $slug)->where('active', true))
            ->firstOrFail();

        $related = News::published()
            ->where('id', '!=', $article->id)
            ->where('category', $article->category)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('front.pages.news-single', [
            'article' => $article,
            'related' => $related,
        ]);
    }
}
