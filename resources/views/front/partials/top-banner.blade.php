<div class="top-banner bg-royal py-[9px] border-b border-white/10">
  <div class="container mx-auto px-10 flex items-center justify-between gap-5 text-[0.72rem] text-white/65 flex-wrap">
    <div class="flex gap-6 items-center flex-wrap">
      <span class="flex items-center gap-1.5">📍 {{ $settings['site_address'] ?? 'Nairobi, Kenya' }}</span>
      <span class="flex items-center gap-1.5">📞 {{ $settings['site_phone'] ?? '+254 700 123 456' }}</span>
      <span class="flex items-center gap-1.5">✉️ {{ $settings['site_email'] ?? 'info@piphanrose.edu.ke' }}</span>
    </div>
    <div class="flex gap-3">
      <a href="/admin" class="text-white/50 hover:text-gold-lt text-[0.7rem] transition-colors">Parent Portal</a>
      <a href="/admin" class="text-white/50 hover:text-gold-lt text-[0.7rem] transition-colors">Staff Portal</a>
      <a href="#" class="text-white/50 hover:text-gold-lt text-[0.7rem] transition-colors">E-Learning</a>
    </div>
  </div>
</div>
