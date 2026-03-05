import './bootstrap';

// Scroll progress + nav shadow
window.addEventListener('scroll', () => {
    const pct = (window.scrollY / (document.body.scrollHeight - window.innerHeight)) * 100;
    const bar = document.getElementById('progress-bar');
    if (bar) bar.style.width = pct + '%';

    const nav = document.getElementById('mainNav');
    if (nav) nav.classList.toggle('scrolled', window.scrollY > 50);

    const btn = document.getElementById('back-top');
    if (btn) {
        btn.classList.toggle('opacity-100', window.scrollY > 400);
        btn.classList.toggle('translate-y-0', window.scrollY > 400);
    }
});

// Scroll reveal
const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => {
        if (e.isIntersecting) {
            e.target.classList.add('in');
            observer.unobserve(e.target);
        }
    });
}, { threshold: 0.12 });

document.querySelectorAll('.reveal, .reveal-l, .reveal-r').forEach(el => observer.observe(el));

// Mobile menu
window.toggleMenu = function () {
    const m = document.getElementById('mobileMenu');
    if (m) {
        m.classList.toggle('hidden');
        document.body.style.overflow = m.classList.contains('hidden') ? '' : 'hidden';
    }
};
