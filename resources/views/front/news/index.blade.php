{{-- resources/views/front/news/index.blade.php --}}
@extends('layouts.app')
@section('title', 'News & Events — Piphan Rose Educational Center')

@section('content')

<div class="news-page-hero">
  <div class="container" style="position:relative;z-index:2">
    <div class="section-label reveal" style="justify-content:center;color:var(--gold-lt)">Latest from School</div>
    <h1 class="news-hero-title">News &amp; Events</h1>
    <p class="news-hero-sub">Stories, achievements, announcements and upcoming events</p>
  </div>
</div>

<div style="background:var(--grey-50)">
  <div class="container">
    <div class="news-articles-grid">
      @forelse($articles as $article)
      <a href="{{ route('news.show', $article) }}" class="article-card reveal" style="transition-delay:{{ ($loop->index % 3) * 0.07 }}s;color:inherit">
        <div class="article-card-img">
          @if($article->hasImage('featured_image'))
            <img src="{{ $article->image('featured_image') }}" alt="{{ $article->title }}">
          @else
            {{ match($article->category) {
                'sports'    => '⚽',
                'academics' => '📚',
                'facilities'=> '🏫',
                'admissions'=> '🎓',
                'community' => '🤝',
                default     => '📰',
            } }}
          @endif
          <div class="article-card-cat">{{ ucfirst($article->category) }}</div>
        </div>
        <div class="article-card-body">
          <div class="article-card-date">{{ $article->published_at?->format('d F Y') }}</div>
          <div class="article-card-title">{{ $article->title }}</div>
          @if($article->excerpt)
          <div class="article-card-excerpt">{{ $article->excerpt }}</div>
          @endif
          <span class="article-card-link">Read Article →</span>
        </div>
      </a>
      @empty
      <div style="grid-column:1/-1;text-align:center;padding:60px;color:var(--grey-500)">
        <div style="font-size:3rem;margin-bottom:16px">📰</div>
        <div style="font-family:var(--font-serif);font-size:1.2rem;color:var(--royal);margin-bottom:8px">No articles yet</div>
        <p>Check back soon for the latest news and updates from Piphan Rose.</p>
      </div>
      @endforelse
    </div>

    {{-- Pagination --}}
    @if($articles->hasPages())
    <div class="pagination">
      {{$articles->links()}}
    </div>
    @endif
  </div>
</div>

@endsection
