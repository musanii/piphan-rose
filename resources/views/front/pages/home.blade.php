@extends('front.layouts.app')

@section('title', config('app.name'))
@section('meta_description', 'Piphan Rose Educational Center — Nairobi\'s premier school with outstanding KCSE results, passionate teachers, and a nurturing environment for every child.')

@section('content')

{{-- ════════════ HERO ════════════ --}}
<section class="hero relative min-h-screen bg-gradient-to-br from-grey-950 via-royal to-royal-mid flex flex-col justify-center overflow-hidden">

  {{-- Grid overlay --}}
  <div class="absolute inset-0 opacity-30" style="background-image:linear-gradient(rgba(255,255,255,.025) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.025) 1px,transparent 1px);background-size:72px 72px"></div>

  {{-- Orbs --}}
  <div class="absolute -top-24 -right-24 w-[600px] h-[600px] rounded-full pointer-events-none" style="background:radial-gradient(circle,rgba(44,95,175,.25),transparent 65%);filter:blur(80px)"></div>
  <div class="absolute -bottom-20 left-[5%] w-[400px] h-[400px] rounded-full pointer-events-none" style="background:radial-gradient(circle,rgba(201,168,76,.12),transparent 60%);filter:blur(80px)"></div>

  {{-- White diagonal at bottom --}}
  <div class="absolute bottom-[-1px] left-0 right-0 h-20 bg-white" style="clip-path:polygon(0 100%,100% 100%,100% 0)"></div>

  <div class="container mx-auto px-10 py-36 relative z-10">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

      {{-- Copy --}}
      <div>
        <div class="inline-flex items-center gap-2.5 bg-gold/15 border border-gold/25 text-gold-lt px-4 py-1.5 rounded-full text-[0.68rem] font-bold tracking-[.12em] uppercase mb-6 opacity-0 animate-[fadeUp_.6s_.2s_cubic-bezier(.16,1,.3,1)_forwards]">
          ✦ Nairobi's Premier Learning Institution
        </div>

        <h1 class="font-serif text-[clamp(2.6rem,4.5vw,4.2rem)] font-bold text-white leading-[1.1] mb-5 opacity-0 animate-[fadeUp_.7s_.35s_cubic-bezier(.16,1,.3,1)_forwards]">
          {!! nl2br(e($settings['hero_headline'])) !!}
        </h1>

        <p class="text-white/60 leading-[1.8] max-w-xl mb-9 opacity-0 animate-[fadeUp_.7s_.5s_cubic-bezier(.16,1,.3,1)_forwards]">
            {{ $settings['hero_subheadline'] ?? 'At Piphan Rose Educational Center, we believe every child carries extraordinary potential. Through academic rigour, character formation, and holistic development, we equip our students to excel in an ever-changing world.' }}
        </p>

        <div class="flex gap-3.5 flex-wrap opacity-0 animate-[fadeUp_.7s_.65s_cubic-bezier(.16,1,.3,1)_forwards]">
          <a href="#admissions" class="inline-flex items-center gap-2.5 px-7 py-4 rounded-lg bg-gold text-grey-950 font-bold text-[0.82rem] uppercase tracking-wide shadow-lg shadow-gold/35 hover:bg-gold-lt hover:-translate-y-0.5 hover:shadow-xl transition-all">
            {{ $settings['hero_cta_label'] ?? 'Apply for Admission' }} →
          </a>
          <a href="#about" class="inline-flex items-center gap-2.5 px-7 py-4 rounded-lg border-[1.5px] border-white/25 text-white/85 font-semibold text-[0.82rem] uppercase tracking-wide hover:border-white/50 hover:bg-white/8 transition-all">
            ▶ Explore Our School
          </a>
        </div>

        {{-- Stats --}}
        <div class="flex gap-8 mt-14 pt-10 border-t border-white/10 flex-wrap opacity-0 animate-[fadeUp_.7s_.8s_cubic-bezier(.16,1,.3,1)_forwards]">
          @foreach([
            ['num' => $settings['stats_students'], 'lbl' => 'Students Enrolled'],
            ['num' => $settings['stats_teachers'], 'lbl' => 'Qualified Teachers'],
            ['num' => $settings['stats_pass_rate'].'%', 'lbl' => 'Pass Rate'],
            ['num' => $settings['stats_years'].'+', 'lbl' => 'Years of Excellence'],
          ] as $stat)
          <div class="text-center">
            <div class="font-serif text-[2.2rem] font-bold text-gold-lt leading-none">{{ $stat['num'] }}</div>
            <div class="text-[0.7rem] text-white/45 mt-1 tracking-wide">{{ $stat['lbl'] }}</div>
          </div>
          @if(!$loop->last)
          <div class="w-px bg-white/10 self-stretch"></div>
          @endif
          @endforeach
        </div>
      </div>

      {{-- Events card --}}
      @if($events->count())
      <div class="opacity-0 animate-[scaleIn_.8s_.5s_cubic-bezier(.16,1,.3,1)_forwards] hidden lg:block">
        <div class="bg-white/7 border border-white/12 rounded-2xl backdrop-blur-md p-8 relative overflow-hidden">
          <div class="absolute top-0 left-0 right-0 h-[3px] bg-gradient-to-r from-gold via-royal-light to-gold bg-[length:200%] animate-shimmer"></div>

          <div class="inline-flex items-center gap-2 bg-gold/12 border border-gold/25 px-3 py-1.5 rounded-full mb-5">
            <div class="w-2 h-2 rounded-full bg-gold animate-pulse"></div>
            <span class="text-[0.66rem] font-bold text-gold-lt tracking-[.08em] uppercase">Term 2 · Academic Year 2024/25</span>
          </div>

          <div class="font-serif text-[1.1rem] text-white mb-4">Upcoming Events</div>

          <div class="flex flex-col gap-2.5">
            @foreach($events->take(3) as $event)
            <div class="flex gap-3.5 items-center bg-white/5 rounded-xl p-3 hover:bg-white/10 transition-colors">
              <div class="w-11 h-11 rounded-xl flex-shrink-0 flex flex-col items-center justify-center bg-gradient-to-br from-royal-bright to-royal-light">
                <span class="font-serif text-[1.1rem] font-bold text-white leading-none">{{ $event->start_date->format('d') }}</span>
                <span class="text-[0.55rem] text-white/70 tracking-wide uppercase">{{ $event->start_date->format('M') }}</span>
              </div>
              <div>
                <div class="text-[0.8rem] font-semibold text-white mb-0.5">{{ $event->title }}</div>
                <div class="text-[0.7rem] text-white/45">{{ $event->venue ?? $event->event_type }}</div>
              </div>
            </div>
            @endforeach
          </div>

          <div class="absolute -bottom-4 -right-4 bg-white rounded-xl p-3.5 flex items-center gap-2.5 shadow-xl shadow-royal/25">
            <span class="text-2xl">🏆</span>
            <div>
              <div class="font-serif text-[1.4rem] font-bold text-royal leading-none">#1</div>
              <div class="text-[0.66rem] text-grey-500 max-w-[60px] leading-tight mt-0.5">Top School Nairobi North 2024</div>
            </div>
          </div>
        </div>
      </div>
      @endif

    </div>
  </div>
</section>

{{-- ════════════ MARQUEE ════════════ --}}
<div class="bg-royal py-[15px] overflow-hidden whitespace-nowrap">
  <div class="inline-flex animate-marquee">
    @foreach(['Academic Excellence','Holistic Development','Character & Values','Innovation in Learning','Sports & Arts','Community Service','STEM Leadership','Outstanding Results'] as $item)
    <span class="font-display text-[0.68rem] tracking-[.18em] uppercase text-white/70 px-8 after:content-['✦'] after:text-gold after:text-[.5rem] after:ml-8">{{ $item }}</span>
    @endforeach
    @foreach(['Academic Excellence','Holistic Development','Character & Values','Innovation in Learning','Sports & Arts','Community Service','STEM Leadership','Outstanding Results'] as $item)
    <span class="font-display text-[0.68rem] tracking-[.18em] uppercase text-white/70 px-8 after:content-['✦'] after:text-gold after:text-[.5rem] after:ml-8">{{ $item }}</span>
    @endforeach
  </div>
</div>

{{-- ════════════ NOTICES BANNER ════════════ --}}
@if($notices->count())
<div class="bg-royal-ghost border-b border-royal-pale py-3">
  <div class="container mx-auto px-10">
    <div class="flex items-center gap-4 flex-wrap">
      <span class="text-[0.7rem] font-bold text-royal bg-royal-pale px-2.5 py-1 rounded uppercase tracking-wide flex-shrink-0">📌 Notices</span>
      @foreach($notices->take(2) as $notice)
      <span class="text-[0.78rem] text-grey-700 font-medium">{{ $notice->title }}</span>
      @if(!$loop->last)
      <span class="text-grey-300 hidden sm:block">·</span>
      @endif
      @endforeach>
    </div>
  </div>
</div>
@endif

{{-- ════════════ ABOUT ════════════ --}}
<section class="py-24 bg-[#FAF8F3]" id="about">
  <div class="container mx-auto px-10">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">

      <div class="reveal-l">
        <div class="w-full aspect-[4/5] rounded-2xl bg-gradient-to-br from-royal via-royal-bright to-royal-light flex items-center justify-center text-8xl relative overflow-hidden">
          <div class="absolute inset-0 opacity-10" style="background:repeating-linear-gradient(45deg,transparent,transparent 30px,rgba(255,255,255,.03) 30px,rgba(255,255,255,.03) 31px)"></div>
          🏫
          <div class="absolute -bottom-5 -right-5 bg-white rounded-xl p-4 flex gap-3.5 items-center shadow-xl shadow-royal/20">
            <div class="font-serif text-[2rem] font-bold text-royal">25</div>
            <div class="text-[0.72rem] text-grey-500 max-w-[80px] leading-tight">Years of educational excellence</div>
          </div>
        </div>
      </div>

      <div>
        <div class="inline-flex items-center gap-2.5 text-[0.7rem] font-bold tracking-[.16em] uppercase text-royal-bright mb-3.5 reveal before:content-[''] before:block before:w-7 before:h-0.5 before:bg-gold">Our Story</div>
        <h2 class="font-serif text-[clamp(1.9rem,3vw,2.8rem)] font-bold text-royal leading-[1.2] mb-4 reveal">A Legacy of <em class="font-serif italic text-royal-bright">Shaping</em> Exceptional Minds</h2>
        <p class="text-[0.95rem] text-grey-600 leading-[1.85] mb-5 reveal">Founded in 2000, Piphan Rose Educational Center has grown into one of Nairobi's most respected institutions. Over 25 years, we have guided over 8,000 students from nursery through secondary school.</p>
        <p class="text-[0.95rem] text-grey-600 leading-[1.85] mb-8 reveal">Our approach combines academic rigour with vibrant co-curricular opportunities — ensuring every student discovers their unique strengths.</p>

        <div class="grid grid-cols-2 gap-3.5">
          @foreach([
            ['icon' => '🎓', 'title' => 'Academic Rigour', 'body' => 'CBC & KCSE curriculum delivered by expert educators'],
            ['icon' => '⚖️', 'title' => 'Values & Character', 'body' => 'Integrity, respect, and servant leadership at our core'],
            ['icon' => '🌍', 'title' => 'Global Perspective', 'body' => 'Preparing students for universities worldwide'],
            ['icon' => '🤝', 'title' => 'Community Impact', 'body' => 'Giving back through service programmes'],
          ] as $i => $pillar)
          <div class="p-4 bg-white rounded-xl border border-grey-200 border-t-[3px] border-t-royal-pale hover:border-t-royal-bright hover:-translate-y-1 hover:shadow-lg hover:shadow-royal/10 transition-all reveal" style="transition-delay:{{ $i * 0.05 }}s">
            <div class="text-2xl mb-2">{{ $pillar['icon'] }}</div>
            <div class="text-[0.8rem] font-bold text-royal mb-1">{{ $pillar['title'] }}</div>
            <div class="text-[0.74rem] text-grey-500 leading-[1.5]">{{ $pillar['body'] }}</div>
          </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ════════════ STATS ════════════ --}}
<section class="py-20 bg-gradient-to-br from-royal via-royal-mid to-[#0d2247] relative overflow-hidden">
  <div class="absolute inset-0 pointer-events-none" style="background:radial-gradient(circle at 20% 50%,rgba(201,168,76,.08),transparent 50%)"></div>
  <div class="container mx-auto px-10">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 relative z-10">
      @foreach([
        ['icon'=>'🎓','num'=>'8,000+','lbl'=>'Alumni Worldwide'],
        ['icon'=>'🏆','num'=>'340+','lbl'=>'National Awards Won'],
        ['icon'=>'📚','num'=>'28','lbl'=>'Subject Areas Offered'],
        ['icon'=>'🌍','num'=>'95%','lbl'=>'University Placement Rate'],
      ] as $i => $s)
      <div class="text-center py-8 px-5 rounded-xl bg-white/5 border border-white/8 hover:bg-white/10 hover:-translate-y-1 transition-all reveal" style="transition-delay:{{ $i * 0.05 }}s">
        <span class="text-[2rem] mb-3 block">{{ $s['icon'] }}</span>
        <span class="font-serif text-[2.6rem] font-bold text-gold-lt leading-none">{{ $s['num'] }}</span>
        <div class="text-[0.76rem] text-white/50 mt-1.5 tracking-wide">{{ $s['lbl'] }}</div>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- ════════════ PROGRAMMES ════════════ --}}
@if($programmes->count())
<section class="py-24 bg-white" id="academics">
  <div class="container mx-auto px-10">
    <div class="max-w-2xl mb-14">
      <div class="text-[0.7rem] font-bold tracking-[.16em] uppercase text-royal-bright mb-3.5 flex items-center gap-2.5 reveal"><span class="block w-7 h-0.5 bg-gold"></span>Academic Programmes</div>
      <h2 class="font-serif text-[clamp(1.9rem,3vw,2.8rem)] font-bold text-royal leading-[1.2] reveal">An Education That <em class="italic text-royal-bright">Goes Beyond</em> the Textbook</h2>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
      @foreach($programmes as $i => $prog)
      <div class="rounded-2xl overflow-hidden border border-grey-200 hover:-translate-y-2 hover:shadow-2xl hover:shadow-royal/15 hover:border-royal-pale transition-all duration-300 reveal" style="transition-delay:{{ $i * 0.05 }}s">
        <div class="h-36 flex items-center justify-center text-7xl relative overflow-hidden" style="background:linear-gradient(135deg,var(--royal) 0%,var(--royal-bright) 100%)">
          {{ $prog->icon_emoji ?? '📚' }}
        </div>
        <div class="p-6">
          <div class="font-serif text-[1.1rem] font-bold text-royal mb-1.5">{{ $prog->title }}</div>
          @if($prog->age_range)
          <div class="text-[0.7rem] font-bold text-royal-bright mb-2.5 tracking-wide">{{ $prog->age_range }}</div>
          @endif
          <p class="text-[0.8rem] text-grey-500 leading-[1.7] mb-4">{{ $prog->excerpt }}</p>
          <a href="{{ route('programmes.show', $prog->slug) }}" class="inline-flex items-center gap-1.5 text-[0.76rem] font-bold text-royal-bright no-underline hover:gap-3 transition-all">Learn More →</a>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>
@endif

{{-- ════════════ TESTIMONIALS ════════════ --}}
@if($testimonials->count())
<section class="py-24 bg-[#FAF8F3]">
  <div class="container mx-auto px-10">
    <div class="text-center max-w-2xl mx-auto mb-14">
      <div class="text-[0.7rem] font-bold tracking-[.16em] uppercase text-royal-bright mb-3.5 flex items-center justify-center gap-2.5 reveal"><span class="block w-7 h-0.5 bg-gold"></span>Voices of Our Community</div>
      <h2 class="font-serif text-[clamp(1.9rem,3vw,2.8rem)] font-bold text-royal leading-[1.2] reveal">What <em class="italic text-royal-bright">Parents, Students</em> &amp; Alumni Say</h2>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      @foreach($testimonials as $i => $testi)
      <div class="bg-white border border-grey-200 rounded-2xl p-7 relative hover:border-royal-pale hover:shadow-xl hover:shadow-royal/12 hover:-translate-y-1.5 transition-all reveal" style="transition-delay:{{ $i * 0.05 }}s">
        <div class="absolute top-4 right-5 font-serif text-[5rem] text-royal-pale leading-none">"</div>
        <div class="text-amber-400 text-sm tracking-[2px] mb-3.5">{{ str_repeat('★', $testi->stars) }}</div>
        <p class="font-serif italic text-[0.9rem] text-grey-700 leading-[1.8] mb-5">"{{ $testi->quote }}"</p>
        <div class="flex gap-3 items-center pt-4 border-t border-grey-100">
          <div class="w-11 h-11 rounded-full flex items-center justify-center font-serif font-bold text-white flex-shrink-0"
               style="background:linear-gradient(135deg,var(--royal),var(--royal-bright))">
            {{ $testi->initials ?? substr($testi->title, 0, 2) }}
          </div>
          <div>
            <div class="text-[0.82rem] font-bold text-grey-800">{{ $testi->title }}</div>
            <div class="text-[0.7rem] text-grey-400 mt-0.5">{{ $testi->role }}</div>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>
@endif

{{-- ════════════ NEWS & EVENTS ════════════ --}}
@if($news->count())
<section class="py-24 bg-white" id="news">
  <div class="container mx-auto px-10">
    <div class="flex justify-between items-end flex-wrap gap-4 mb-14">
      <div>
        <div class="text-[0.7rem] font-bold tracking-[.16em] uppercase text-royal-bright mb-3.5 flex items-center gap-2.5 reveal"><span class="block w-7 h-0.5 bg-gold"></span>News &amp; Events</div>
        <h2 class="font-serif text-[clamp(1.9rem,3vw,2.8rem)] font-bold text-royal leading-[1.2] reveal">Stay <em class="italic text-royal-bright">Informed</em> &amp; Involved</h2>
      </div>
      <a href="{{ route('news.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg text-[0.78rem] font-bold text-royal border-[1.5px] border-royal-pale hover:bg-royal-ghost hover:border-royal-bright transition-all reveal mb-4">View All News →</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-[1.4fr_1fr] gap-8">

      {{-- Featured article --}}
      @if($featuredNews)
      <div class="rounded-2xl overflow-hidden border border-grey-200 hover:shadow-2xl hover:shadow-royal/14 hover:-translate-y-1 transition-all cursor-pointer reveal-l">
        <div class="h-64 bg-gradient-to-br from-royal via-royal-bright to-royal-light flex items-center justify-center text-8xl relative">
          @if($featuredNews->hasImage('thumbnail'))
          <img src="{{ $featuredNews->image('thumbnail') }}" alt="{{ $featuredNews->title }}" class="w-full h-full object-cover absolute inset-0">
          @else
          📰
          @endif
          <div class="absolute bottom-3.5 left-3.5 bg-gold text-grey-950 text-[0.64rem] font-bold tracking-wide uppercase px-2.5 py-1 rounded">{{ $featuredNews->category_label }}</div>
        </div>
        <div class="p-6">
          <div class="text-[0.7rem] text-grey-400 font-mono mb-2">{{ $featuredNews->published_at?->format('d F Y') }}</div>
          <h3 class="font-serif text-[1.2rem] font-bold text-royal leading-[1.3] mb-2.5">{{ $featuredNews->title }}</h3>
          <p class="text-[0.82rem] text-grey-500 leading-[1.7]">{{ $featuredNews->excerpt }}</p>
          <a href="{{ route('news.show', $featuredNews->slug) }}" class="inline-flex items-center gap-1.5 mt-4 text-[0.76rem] font-bold text-royal-bright no-underline">Read Full Story →</a>
        </div>
      </div>
      @endif

      {{-- News list --}}
      <div class="flex flex-col gap-3.5 reveal-r">
        @foreach($news->take(5) as $article)
        <a href="{{ route('news.show', $article->slug) }}" class="flex gap-4 p-4 bg-grey-50 rounded-xl border border-grey-100 no-underline hover:bg-royal-ghost hover:border-royal-pale hover:translate-x-1 transition-all">
          <div class="w-12 h-12 rounded-lg flex-shrink-0 bg-royal flex flex-col items-center justify-center">
            <span class="font-serif text-[1.2rem] font-bold text-white leading-none">{{ $article->published_at?->format('d') ?? '--' }}</span>
            <span class="text-[0.55rem] text-white/65 tracking-wide uppercase">{{ $article->published_at?->format('M') ?? '' }}</span>
          </div>
          <div>
            <div class="text-[0.82rem] font-bold text-grey-800 leading-[1.3] mb-0.5">{{ $article->title }}</div>
            <div class="text-[0.68rem] text-royal-bright font-semibold">{{ $article->category_label }}</div>
          </div>
        </a>
        @endforeach
      </div>

    </div>
  </div>
</section>
@endif

{{-- ════════════ ADMISSIONS CTA ════════════ --}}
<section class="py-24 bg-gradient-to-br from-royal via-royal-mid to-[#0d2247] relative overflow-hidden text-center" id="admissions">
  <div class="absolute inset-0 pointer-events-none" style="background-image:linear-gradient(rgba(255,255,255,.025) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.025) 1px,transparent 1px);background-size:56px 56px"></div>
  <div class="container mx-auto px-10 relative z-10">
    <div class="inline-block bg-gold/15 border border-gold/25 text-gold-lt px-4 py-1.5 rounded-full text-[0.68rem] font-bold tracking-[.12em] uppercase mb-5 reveal">Admissions 2025/2026 Open</div>
    <h2 class="font-serif text-[clamp(2rem,4vw,3.2rem)] font-bold text-white mb-4 reveal">Begin Your Child's<br>Journey With Us</h2>
    <p class="text-white/60 max-w-xl mx-auto mb-9 text-base leading-[1.7] reveal">Limited places available for Form 1, Primary Grade 1, and ECD. We welcome students from all backgrounds.</p>
    <div class="flex gap-3.5 justify-center flex-wrap reveal mb-16">
      <a href="#contact" class="inline-flex items-center gap-2.5 px-7 py-4 rounded-lg bg-gold text-grey-950 font-bold text-[0.82rem] uppercase tracking-wide shadow-lg shadow-gold/35 hover:bg-gold-lt hover:-translate-y-0.5 transition-all">Apply for Admission</a>
      <a href="#" class="inline-flex items-center gap-2.5 px-7 py-4 rounded-lg border-[1.5px] border-white/25 text-white/85 font-semibold text-[0.82rem] uppercase tracking-wide hover:border-white/50 hover:bg-white/8 transition-all">Download Prospectus</a>
    </div>
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
      @foreach([
        ['num'=>'1','title'=>'Submit Application','body'=>'Complete the online form with student details and documents'],
        ['num'=>'2','title'=>'Entrance Assessment','body'=>'Attend placement test & interview — families welcome'],
        ['num'=>'3','title'=>'Offer Letter','body'=>'Receive your admission offer within 5 business days'],
        ['num'=>'4','title'=>'Enrol & Join','body'=>'Pay registration fee, collect uniform, and begin!'],
      ] as $step)
      <div class="text-center reveal" style="transition-delay:{{ $loop->index * 0.07 }}s">
        <div class="w-13 h-13 rounded-full mx-auto mb-3 bg-white/8 border-2 border-gold/30 flex items-center justify-center font-display text-[1.1rem] font-bold text-gold-lt w-[52px] h-[52px]">{{ $step['num'] }}</div>
        <div class="text-[0.8rem] font-bold text-white mb-1">{{ $step['title'] }}</div>
        <div class="text-[0.72rem] text-white/45 leading-[1.5]">{{ $step['body'] }}</div>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- ════════════ CONTACT ════════════ --}}
<section class="py-24 bg-grey-50" id="contact">
  <div class="container mx-auto px-10">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">

      <div>
        <div class="text-[0.7rem] font-bold tracking-[.16em] uppercase text-royal-bright mb-3.5 flex items-center gap-2.5 reveal"><span class="block w-7 h-0.5 bg-gold"></span>Get In Touch</div>
        <h2 class="font-serif text-[clamp(1.9rem,3vw,2.8rem)] font-bold text-royal leading-[1.2] mb-3 reveal">We'd Love<br>to <em class="italic text-royal-bright">Hear From You</em></h2>
        <p class="text-[0.95rem] text-grey-600 leading-[1.85] mb-8 reveal">Whether you're enquiring about admissions, want to schedule a visit, or have a question — we're here to help.</p>
        <div class="flex flex-col gap-4">
          @foreach([
            ['icon'=>'📍','lbl'=>'Address','val'=> $settings['site_address'] ?? 'P.O. Box 12345, Westlands, Nairobi, Kenya'],
            ['icon'=>'📞','lbl'=>'Phone','val'=> $settings['site_phone'] ?? '+254 700 123 456'],
            ['icon'=>'✉️','lbl'=>'Email','val'=> $settings['site_email'] ?? 'info@piphanrose.edu.ke'],
            ['icon'=>'🕐','lbl'=>'Office Hours','val'=>'Mon – Fri: 7:00am – 5:30pm · Sat: 8:00am – 1:00pm'],
          ] as $i => $ci)
          <div class="flex gap-4 p-4 bg-white rounded-xl border border-grey-200 hover:border-royal-bright hover:bg-royal-ghost transition-all reveal" style="transition-delay:{{ $i * 0.05 }}s">
            <div class="w-10 h-10 bg-royal-ghost rounded-2xl flex items-center justify-center text-lg flex-shrink-0">{{ $ci['icon'] }}</div>
            <div>
              <div class="text-[0.66rem] font-bold uppercase tracking-[.08em] text-grey-400 mb-0.5">{{ $ci['lbl'] }}</div>
              <div class="text-[0.85rem] font-semibold text-grey-800">{{ $ci['val'] }}</div>
            </div>
          </div>
          @endforeach
        </div>
      </div>

      {{-- Contact form --}}
      <div class="bg-white rounded-2xl p-9 border border-grey-200 shadow-md shadow-royal/7 reveal-r">
        <div class="font-serif text-[1.3rem] font-bold text-royal mb-1.5">Send Us a Message</div>
        <div class="text-[0.8rem] text-grey-500 mb-7">We respond to all enquiries within one business day.</div>

        <form action="{{ route('enquiries.store') }}" method="POST" class="space-y-4">
          @csrf
          <div class="grid grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
              <label class="text-[0.68rem] font-bold uppercase tracking-[.07em] text-grey-600">First Name</label>
              <input type="text" name="first_name" placeholder="Jane" required
                class="px-3.5 py-2.5 border-[1.5px] border-grey-200 rounded-lg font-body text-[0.85rem] text-grey-800 bg-white outline-none focus:border-royal-bright focus:ring-2 focus:ring-royal/10 transition-all">
            </div>
            <div class="flex flex-col gap-1.5">
              <label class="text-[0.68rem] font-bold uppercase tracking-[.07em] text-grey-600">Last Name</label>
              <input type="text" name="last_name" placeholder="Doe" required
                class="px-3.5 py-2.5 border-[1.5px] border-grey-200 rounded-lg font-body text-[0.85rem] text-grey-800 bg-white outline-none focus:border-royal-bright focus:ring-2 focus:ring-royal/10 transition-all">
            </div>
          </div>
          <div class="flex flex-col gap-1.5">
            <label class="text-[0.68rem] font-bold uppercase tracking-[.07em] text-grey-600">Email Address</label>
            <input type="email" name="email" placeholder="you@email.com" required
              class="px-3.5 py-2.5 border-[1.5px] border-grey-200 rounded-lg font-body text-[0.85rem] text-grey-800 bg-white outline-none focus:border-royal-bright focus:ring-2 focus:ring-royal/10 transition-all">
          </div>
          <div class="flex flex-col gap-1.5">
            <label class="text-[0.68rem] font-bold uppercase tracking-[.07em] text-grey-600">Phone Number</label>
            <input type="tel" name="phone" placeholder="+254..."
              class="px-3.5 py-2.5 border-[1.5px] border-grey-200 rounded-lg font-body text-[0.85rem] text-grey-800 bg-white outline-none focus:border-royal-bright focus:ring-2 focus:ring-royal/10 transition-all">
          </div>
          <div class="flex flex-col gap-1.5">
            <label class="text-[0.68rem] font-bold uppercase tracking-[.07em] text-grey-600">Enquiry Type</label>
            <select name="enquiry_type" class="px-3.5 py-2.5 border-[1.5px] border-grey-200 rounded-lg font-body text-[0.85rem] text-grey-800 bg-white outline-none focus:border-royal-bright focus:ring-2 focus:ring-royal/10 transition-all">
              <option>Admissions Enquiry</option>
              <option>Fees & Finance</option>
              <option>Campus Visit / Tour</option>
              <option>Academic Information</option>
              <option>General Enquiry</option>
            </select>
          </div>
          <div class="flex flex-col gap-1.5">
            <label class="text-[0.68rem] font-bold uppercase tracking-[.07em] text-grey-600">Message</label>
            <textarea name="message" placeholder="Tell us how we can help…" required rows="4"
              class="px-3.5 py-2.5 border-[1.5px] border-grey-200 rounded-lg font-body text-[0.85rem] text-grey-800 bg-white outline-none focus:border-royal-bright focus:ring-2 focus:ring-royal/10 transition-all resize-y"></textarea>
          </div>
          <button type="submit"
            class="w-full py-3.5 bg-gradient-to-br from-royal-mid to-royal-bright text-white border-none rounded-lg font-body text-[0.82rem] font-bold uppercase tracking-wide cursor-pointer hover:-translate-y-0.5 hover:shadow-lg hover:shadow-royal/35 transition-all">
            Send Message →
          </button>
        </form>
      </div>

    </div>
  </div>
</section>

@endsection
