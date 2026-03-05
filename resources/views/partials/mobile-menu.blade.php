{{-- resources/views/partials/mobile-menu.blade.php --}}
<div class="mobile-menu" id="mobileMenu" aria-label="Mobile navigation">
  <button class="mobile-menu-close" onclick="toggleMenu()" aria-label="Close menu">✕</button>
  <a href="{{ route('home') }}#about"      onclick="toggleMenu()">About Us</a>
  <a href="{{ route('home') }}#academics"  onclick="toggleMenu()">Academics</a>
  <a href="{{ route('home') }}#admissions" onclick="toggleMenu()">Admissions</a>
  <a href="{{ route('home') }}#life"       onclick="toggleMenu()">School Life</a>
  <a href="{{ route('news.index') }}"       onclick="toggleMenu()">News & Events</a>
  <a href="{{ route('home') }}#contact"    onclick="toggleMenu()">Contact</a>
  <a href="/cms" style="color:var(--gold-lt);margin-top:20px;" target="_blank">→ Staff / CMS Portal</a>
  <a href="{{ route('home') }}#admissions" class="cta-primary" style="margin-top:16px;justify-content:center">Apply Now</a>
</div>
