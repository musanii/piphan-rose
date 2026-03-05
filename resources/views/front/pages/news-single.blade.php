@extends('front.layouts.app')
@section('title', $article->title)
@section('content')
<div class="py-20 bg-gradient-to-br from-royal to-royal-bright text-white">
  <div class="container mx-auto px-10 max-w-4xl">
    <div class="text-gold-lt text-[0.7rem] font-bold uppercase tracking-[.12em] mb-4">{{ $article->category_label }} · {{ $article->published_at?->format('d F Y') }}</div>
    <h1 class="font-serif text-[clamp(1.8rem,3vw,3rem)] font-bold leading-[1.15]">{{ $article->title }}</h1>
  </div>
</div>

<div class="py-16">
  <div class="container mx-auto px-10 max-w-4xl">
    @if($article->excerpt)
    <div class="text-[1.05rem] text-grey-600 leading-[1.8] mb-8 font-serif italic border-l-4 border-royal-bright pl-6">{{ $article->excerpt }}</div>
    @endif
    <div class="prose prose-lg max-w-none text-grey-700">{!! $article->content !!}</div>

    @if($related->count())
    <div class="mt-16 pt-12 border-t border-grey-100">
      <h3 class="font-serif text-[1.3rem] font-bold text-royal mb-6">Related Articles</h3>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        @foreach($related as $r)
        <a href="{{ route('news.show', $r->slug) }}" class="no-underline p-4 bg-grey-50 rounded-xl border border-grey-200 hover:bg-royal-ghost hover:border-royal-pale transition-all">
          <div class="font-bold text-[0.85rem] text-grey-800 mb-1">{{ $r->title }}</div>
          <div class="text-[0.72rem] text-grey-400">{{ $r->published_at?->format('d M Y') }}</div>
        </a>
        @endforeach
      </div>
    </div>
    @endif
  </div>
</div>
@endsection
