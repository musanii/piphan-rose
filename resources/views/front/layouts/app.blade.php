<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', config('app.name', 'Piphan Rose Educational Center')) — Excellence in Education</title>
<meta name="description" content="@yield('meta_description', 'Piphan Rose Educational Center — Nairobi\'s premier school offering ECD, Primary and Secondary education with outstanding results.')">
<meta property="og:title" content="@yield('title', config('app.name'))">
<meta property="og:description" content="@yield('meta_description', '')">
@if(View::hasSection('og_image'))
<meta property="og:image" content="@yield('og_image')">
@endif
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Libre+Baskerville:ital,wght@0,400;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Cinzel:wght@400;600;700&display=swap" rel="stylesheet">
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-body text-grey-800 bg-white overflow-x-hidden">

{{-- Scroll progress bar --}}
<div id="progress-bar" class="fixed top-0 left-0 h-[3px] w-0 bg-gradient-to-r from-royal-bright to-gold z-[9999] transition-all duration-100"></div>

{{-- Top Banner --}}
@include('front.partials.top-banner')

{{-- Navigation --}}
@include('front.partials.nav')

{{-- Flash Messages --}}
@if(session('success'))
<div class="bg-green-100 border-l-4 border-green-500 text-green-800 px-6 py-4 text-sm font-semibold" role="alert">
    {{ session('success') }}
</div>
@endif

{{-- Page Content --}}
@yield('content')

{{-- Footer --}}
@include('front.partials.footer')

{{-- Back to top --}}
<button id="back-top"
    onclick="window.scrollTo({top:0,behavior:'smooth'})"
    class="fixed bottom-8 right-8 z-[400] w-11 h-11 rounded-full bg-royal text-white text-lg shadow-xl opacity-0 translate-y-5 transition-all duration-300 flex items-center justify-center hover:bg-royal-bright hover:-translate-y-1">
    ↑
</button>

@stack('scripts')
<script>
// Scroll progress
window.addEventListener('scroll', () => {
    const pct = (window.scrollY / (document.body.scrollHeight - window.innerHeight)) * 100;
    document.getElementById('progress-bar').style.width = pct + '%';
    document.getElementById('mainNav').classList.toggle('scrolled', window.scrollY > 50);
    document.getElementById('back-top').classList.toggle('opacity-100', window.scrollY > 400);
    document.getElementById('back-top').classList.toggle('translate-y-0', window.scrollY > 400);
});
// Scroll reveal
const obs = new IntersectionObserver((entries) => {
    entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('in'); obs.unobserve(e.target); } });
}, { threshold: 0.12 });
document.querySelectorAll('.reveal, .reveal-l, .reveal-r').forEach(el => obs.observe(el));
// Mobile menu
function toggleMenu() {
    const m = document.getElementById('mobileMenu');
    m.classList.toggle('hidden');
    document.body.style.overflow = m.classList.contains('hidden') ? '' : 'hidden';
}
</script>
</body>
</html>
