@extends('front.layouts.app')
@section('title', 'Academic Programmes')
@section('content')
<div class="py-20 bg-gradient-to-br from-royal to-royal-bright text-white text-center" style="display:flex;align-items:center;justify-content:center;flex-direction:column;min-height:260px">
  <h1 class="font-serif text-4xl font-bold mb-3">Academic Programmes</h1>
  <p class="text-white/65 max-w-lg">From Early Childhood to Form 4 — a world-class education at every stage.</p>
</div>

<div class="py-20">
  <div class="container mx-auto px-10">
    @foreach($programmes as $level => $progs)
    <div class="mb-20" id="{{ $level }}">
      <h2 class="font-serif text-2xl font-bold text-royal mb-8 pb-4 border-b border-grey-200">
        {{ match($level) {
          'ecd' => '🌱 Early Childhood (ECD)',
          'primary' => '📖 Primary School',
          'secondary' => '🎓 Secondary School',
          default => '⭐ '.ucfirst($level)
        } }}
      </h2>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($progs as $prog)
        <a href="{{ route('programmes.show', $prog->slug) }}" class="no-underline rounded-2xl overflow-hidden border border-grey-200 hover:shadow-xl hover:shadow-royal/12 hover:-translate-y-1.5 transition-all block">
          <div class="h-36 flex items-center justify-center text-6xl" style="background:linear-gradient(135deg,var(--royal) 0%,var(--royal-bright) 100%)">{{ $prog->icon_emoji ?? '📚' }}</div>
          <div class="p-6">
            <div class="font-serif text-[1.05rem] font-bold text-royal mb-2">{{ $prog->title }}</div>
            <p class="text-[0.8rem] text-grey-500 leading-[1.7]">{{ Str::limit($prog->excerpt, 120) }}</p>
          </div>
        </a>
        @endforeach
      </div>
    </div>
    @endforeach
  </div>
</div>
@endsection
