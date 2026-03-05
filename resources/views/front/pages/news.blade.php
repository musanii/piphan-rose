@extends('front.layouts.app')
@section('title', 'News & Events')
@section('content')
<div class="py-16 bg-gradient-to-br from-royal to-royal-bright text-white text-center" style="min-height:240px;display:flex;align-items:center;justify-content:center;flex-direction:column">
  <div class="text-[0.7rem] font-bold tracking-[.16em] uppercase text-gold-lt mb-3">Piphan Rose · Latest</div>
  <h1 class="font-serif text-4xl font-bold">News &amp; Events</h1>
</div>

<div class="py-16">
  <div class="container mx-auto px-10">
    <div class="flex gap-3 flex-wrap mb-10">
      <a href="{{ route('news.index') }}" class="px-4 py-2 rounded-lg text-[0.76rem] font-bold {{ !$category ? 'bg-royal text-white' : 'bg-grey-100 text-grey-600 hover:bg-royal-ghost hover:text-royal' }} transition-all no-underline">All</a>
      @foreach(['news','achievement','sports','academics','admissions','facilities'] as $cat)
      <a href="{{ route('news.index', ['category' => $cat]) }}" class="px-4 py-2 rounded-lg text-[0.76rem] font-bold {{ $category === $cat ? 'bg-royal text-white' : 'bg-grey-100 text-grey-600 hover:bg-royal-ghost hover:text-royal' }} transition-all no-underline capitalize">{{ $cat }}</a>
      @endforeach
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      @foreach($news as $article)
      <a href="{{ route('news.show', $article->slug) }}" class="no-underline rounded-2xl overflow-hidden border border-grey-200 hover:shadow-xl hover:shadow-royal/12 hover:-translate-y-1 transition-all block">
        <div class="h-48 bg-gradient-to-br from-royal to-royal-bright flex items-center justify-center text-6xl relative">
          @if($article->hasImage('thumbnail'))
          <img src="{{ $article->image('thumbnail') }}" class="w-full h-full object-cover absolute inset-0" alt="{{ $article->title }}">
          @else
          📰
          @endif
          <span class="absolute bottom-3 left-3 bg-gold text-grey-950 text-[0.64rem] font-bold uppercase tracking-wide px-2.5 py-1 rounded">{{ $article->category_label }}</span>
        </div>
        <div class="p-5">
          <div class="text-[0.7rem] text-grey-400 font-mono mb-2">{{ $article->published_at?->format('d M Y') }}</div>
          <h2 class="font-serif text-[1rem] font-bold text-royal leading-[1.3] mb-2">{{ $article->title }}</h2>
          <p class="text-[0.78rem] text-grey-500 leading-[1.6]">{{ Str::limit($article->excerpt, 120) }}</p>
        </div>
      </a>
      @endforeach
    </div>

    <div class="mt-10">{{ $news->links() }}</div>
  </div>
</div>
@endsection
