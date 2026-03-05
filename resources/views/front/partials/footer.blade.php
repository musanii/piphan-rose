<footer class="bg-grey-950 text-white/75">
  <div class="container mx-auto px-10 py-16 pb-10">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">

      {{-- Brand --}}
      <div>
        <div class="w-12 h-12 rounded-full bg-gradient-to-br from-royal to-royal-bright flex items-center justify-center font-display text-base font-bold text-white mb-4">PR</div>
        <div class="font-display text-base text-white font-semibold tracking-wide">Piphan Rose Educational Center</div>
        <div class="text-gold text-[0.7rem] tracking-widest uppercase mt-1 mb-3">Excellence · Integrity · Leadership</div>
        <p class="text-[0.78rem] text-white/45 leading-relaxed max-w-[280px]">Providing world-class education to the children of Kenya since 2000. Shaping confident, compassionate graduates.</p>
        <div class="flex gap-2.5 mt-5">
          <a href="#" class="w-9 h-9 rounded-lg bg-white/10 border border-white/10 flex items-center justify-center text-sm hover:bg-royal-bright hover:border-royal-bright transition-all">📘</a>
          <a href="#" class="w-9 h-9 rounded-lg bg-white/10 border border-white/10 flex items-center justify-center text-sm hover:bg-royal-bright transition-all">𝕏</a>
          <a href="#" class="w-9 h-9 rounded-lg bg-white/10 border border-white/10 flex items-center justify-center text-sm hover:bg-royal-bright transition-all">📸</a>
          <a href="#" class="w-9 h-9 rounded-lg bg-white/10 border border-white/10 flex items-center justify-center text-sm hover:bg-royal-bright transition-all">▶️</a>
        </div>
      </div>

      {{-- Quick links --}}
      <div>
        <div class="text-[0.68rem] font-bold uppercase tracking-[.12em] text-white/40 mb-4">Quick Links</div>
        <ul class="flex flex-col gap-2 list-none">
          <li><a href="#about" class="text-[0.8rem] text-white/55 hover:text-gold-lt transition-colors no-underline">About Us</a></li>
          <li><a href="{{ route('programmes.index') }}" class="text-[0.8rem] text-white/55 hover:text-gold-lt transition-colors no-underline">Academics</a></li>
          <li><a href="#admissions" class="text-[0.8rem] text-white/55 hover:text-gold-lt transition-colors no-underline">Admissions</a></li>
          <li><a href="#life" class="text-[0.8rem] text-white/55 hover:text-gold-lt transition-colors no-underline">School Life</a></li>
          <li><a href="{{ route('news.index') }}" class="text-[0.8rem] text-white/55 hover:text-gold-lt transition-colors no-underline">News &amp; Events</a></li>
          <li><a href="#contact" class="text-[0.8rem] text-white/55 hover:text-gold-lt transition-colors no-underline">Contact Us</a></li>
        </ul>
      </div>

      {{-- Portals --}}
      <div>
        <div class="text-[0.68rem] font-bold uppercase tracking-[.12em] text-white/40 mb-4">Portals &amp; Resources</div>
        <ul class="flex flex-col gap-2 list-none">
          <li><a href="/admin" class="text-[0.8rem] text-white/55 hover:text-gold-lt transition-colors no-underline">Parent Portal</a></li>
          <li><a href="/admin" class="text-[0.8rem] text-white/55 hover:text-gold-lt transition-colors no-underline">Staff Portal</a></li>
          <li><a href="#" class="text-[0.8rem] text-white/55 hover:text-gold-lt transition-colors no-underline">E-Learning Platform</a></li>
          <li><a href="#" class="text-[0.8rem] text-white/55 hover:text-gold-lt transition-colors no-underline">School Calendar</a></li>
          <li><a href="#" class="text-[0.8rem] text-white/55 hover:text-gold-lt transition-colors no-underline">Fees Structure 2025</a></li>
          <li><a href="#" class="text-[0.8rem] text-white/55 hover:text-gold-lt transition-colors no-underline">Download Prospectus</a></li>
        </ul>
      </div>

      {{-- Newsletter --}}
      <div>
        <div class="text-[0.68rem] font-bold uppercase tracking-[.12em] text-white/40 mb-4">Stay Connected</div>
        <p class="text-[0.78rem] text-white/40 leading-relaxed mb-4">Subscribe for school news, events, and updates.</p>
        <form action="#" method="POST" class="flex flex-col gap-2.5">
          @csrf
          <input type="email" name="email" placeholder="Your email address" required
            class="w-full px-3.5 py-2.5 border border-white/10 rounded-lg bg-white/8 font-body text-[0.8rem] text-white placeholder-white/30 outline-none focus:border-royal-light">
          <button type="submit"
            class="w-full py-2.5 bg-royal-bright text-white border-none rounded-lg font-body text-[0.76rem] font-bold uppercase tracking-wide cursor-pointer hover:bg-royal-light transition-colors">
            Subscribe to Newsletter
          </button>
        </form>
        <div class="mt-5 p-3.5 bg-gold/10 rounded-lg border border-gold/20">
          <div class="text-[0.66rem] font-bold text-gold tracking-widest uppercase mb-1">Accreditations</div>
          <div class="text-[0.74rem] text-white/45 leading-relaxed">Kenya National Examinations Council · Ministry of Education Kenya</div>
        </div>
      </div>

    </div>

    <div class="border-t border-white/8 pt-5 flex flex-wrap justify-between items-center gap-3">
      <div class="text-[0.72rem] text-white/30">© {{ date('Y') }} Piphan Rose Educational Center. All rights reserved. | Registered by the Ministry of Education, Kenya.</div>
      <div class="flex gap-5">
        <a href="#" class="text-[0.72rem] text-white/30 hover:text-white/65 no-underline transition-colors">Privacy Policy</a>
        <a href="#" class="text-[0.72rem] text-white/30 hover:text-white/65 no-underline transition-colors">Terms of Use</a>
        <a href="#" class="text-[0.72rem] text-white/30 hover:text-white/65 no-underline transition-colors">Safeguarding</a>
        <a href="/admin" class="text-[0.72rem] text-white/30 hover:text-gold transition-colors">⚙ CMS</a>
      </div>
    </div>
  </div>
</footer>
