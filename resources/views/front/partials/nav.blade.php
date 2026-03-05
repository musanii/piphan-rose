<nav id="mainNav" class="sticky top-0 z-[500] h-20 bg-white border-b border-grey-100 shadow-sm transition-all duration-300">
  <div class="container mx-auto px-10 h-full flex items-center justify-between gap-6">

    {{-- Logo --}}
    <a href="{{ route('home') }}" class="flex items-center gap-3.5 no-underline">
      <div class="w-12 h-12 rounded-full bg-gradient-to-br from-royal to-royal-bright flex items-center justify-center font-display text-base font-bold text-white shadow ring-4 ring-royal/10 flex-shrink-0">PR</div>
      <div class="leading-tight">
        <span class="block font-display text-[0.88rem] font-bold text-royal tracking-wide">Piphan Rose</span>
        <span class="block text-[0.6rem] text-grey-400 tracking-[.1em] uppercase mt-[1px]">Educational Center</span>
      </div>
    </a>

    {{-- Desktop links --}}
    <ul class="hidden lg:flex items-center gap-0.5 list-none">
      <li><a href="#about" class="block px-3.5 py-2.5 text-[0.8rem] font-medium text-grey-700 rounded-lg hover:bg-royal-ghost hover:text-royal transition-all">About Us</a></li>
      <li class="relative group">
        <a href="{{ route('programmes.index') }}" class="block px-3.5 py-2.5 text-[0.8rem] font-medium text-grey-700 rounded-lg hover:bg-royal-ghost hover:text-royal transition-all">Academics ▾</a>
        <div class="absolute top-[calc(100%+8px)] left-1/2 -translate-x-1/2 bg-white border border-grey-200 rounded-xl shadow-xl p-2 min-w-[200px] hidden group-hover:block z-10 animate-fade-in">
          <a href="{{ route('programmes.index') }}" class="block px-3.5 py-2.5 rounded-lg text-[0.78rem] text-grey-700 hover:bg-royal-ghost hover:text-royal transition-all">All Programmes</a>
          <a href="{{ route('programmes.index') }}#ecd" class="block px-3.5 py-2.5 rounded-lg text-[0.78rem] text-grey-700 hover:bg-royal-ghost hover:text-royal transition-all">Early Childhood</a>
          <a href="{{ route('programmes.index') }}#primary" class="block px-3.5 py-2.5 rounded-lg text-[0.78rem] text-grey-700 hover:bg-royal-ghost hover:text-royal transition-all">Primary School</a>
          <a href="{{ route('programmes.index') }}#secondary" class="block px-3.5 py-2.5 rounded-lg text-[0.78rem] text-grey-700 hover:bg-royal-ghost hover:text-royal transition-all">Secondary School</a>
        </div>
      </li>
      <li><a href="#admissions" class="block px-3.5 py-2.5 text-[0.8rem] font-medium text-grey-700 rounded-lg hover:bg-royal-ghost hover:text-royal transition-all">Admissions</a></li>
      <li><a href="#life" class="block px-3.5 py-2.5 text-[0.8rem] font-medium text-grey-700 rounded-lg hover:bg-royal-ghost hover:text-royal transition-all">School Life</a></li>
      <li><a href="{{ route('news.index') }}" class="block px-3.5 py-2.5 text-[0.8rem] font-medium text-grey-700 rounded-lg hover:bg-royal-ghost hover:text-royal transition-all">News</a></li>
      <li><a href="#contact" class="block px-3.5 py-2.5 text-[0.8rem] font-medium text-grey-700 rounded-lg hover:bg-royal-ghost hover:text-royal transition-all">Contact</a></li>
    </ul>

    <div class="flex items-center gap-2.5">
      <a href="/admin" class="hidden lg:inline-flex items-center gap-2 px-4 py-2.5 rounded-lg text-[0.78rem] font-bold text-royal border-[1.5px] border-royal-pale hover:bg-royal-ghost hover:border-royal-bright transition-all">Parent Portal</a>
      <a href="#admissions" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg text-[0.78rem] font-bold text-white bg-gradient-to-br from-royal-mid to-royal-bright shadow-md shadow-royal/30 hover:shadow-lg hover:-translate-y-px transition-all">Apply Now</a>
      <button class="lg:hidden flex flex-col gap-[5px] bg-none border-none cursor-pointer p-1.5" onclick="toggleMenu()" aria-label="Menu">
        <span class="block w-[22px] h-0.5 bg-grey-700 rounded transition-all"></span>
        <span class="block w-[22px] h-0.5 bg-grey-700 rounded transition-all"></span>
        <span class="block w-[22px] h-0.5 bg-grey-700 rounded transition-all"></span>
      </button>
    </div>
  </div>
</nav>

{{-- Mobile Menu --}}
<div id="mobileMenu" class="hidden fixed inset-0 z-[400] bg-royal px-7 pt-24 pb-10 flex-col gap-2">
  <button onclick="toggleMenu()" class="fixed top-6 right-6 w-11 h-11 rounded-full bg-white/10 border-none text-white text-xl cursor-pointer flex items-center justify-center">✕</button>
  <a href="{{ route('home') }}" onclick="toggleMenu()" class="py-4 border-b border-white/10 font-serif text-lg text-white/85 no-underline">Home</a>
  <a href="{{ route('programmes.index') }}" onclick="toggleMenu()" class="py-4 border-b border-white/10 font-serif text-lg text-white/85 no-underline">Academics</a>
  <a href="#admissions" onclick="toggleMenu()" class="py-4 border-b border-white/10 font-serif text-lg text-white/85 no-underline">Admissions</a>
  <a href="#life" onclick="toggleMenu()" class="py-4 border-b border-white/10 font-serif text-lg text-white/85 no-underline">School Life</a>
  <a href="{{ route('news.index') }}" onclick="toggleMenu()" class="py-4 border-b border-white/10 font-serif text-lg text-white/85 no-underline">News &amp; Events</a>
  <a href="#contact" onclick="toggleMenu()" class="py-4 border-b border-white/10 font-serif text-lg text-white/85 no-underline">Contact</a>
  <a href="/admin" class="mt-5 text-gold-lt font-bold text-base no-underline">→ Parent Portal</a>
</div>
