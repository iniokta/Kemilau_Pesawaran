/**
 * Main JavaScript - Pesawaran SmartTour
 */
document.addEventListener('DOMContentLoaded', () => {
    // Mobile nav toggle
    const navToggle = document.getElementById('navToggle');
    const navLinks = document.getElementById('navLinks');
    if (navToggle && navLinks) {
        navToggle.addEventListener('click', () => {
            navLinks.classList.toggle('active');
            navToggle.classList.toggle('active');
        });
        navLinks.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('active');
                navToggle.classList.remove('active');
            });
        });
    }

    // Sticky navbar
    const navbar = document.getElementById('navbar');
    if (navbar) {
        window.addEventListener('scroll', () => {
            navbar.classList.toggle('scrolled', window.scrollY > 50);
        });
    }

    // Scroll reveal
    const reveals = document.querySelectorAll('.reveal');
    if (reveals.length > 0) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });
        reveals.forEach(el => observer.observe(el));
    }

    // Animated counters
    const counters = document.querySelectorAll('[data-count]');
    if (counters.length > 0) {
        const counterObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const el = entry.target;
                    const target = parseInt(el.dataset.count);
                    const suffix = el.dataset.suffix || '';
                    const prefix = el.dataset.prefix || '';
                    let current = 0;
                    const step = Math.max(1, Math.floor(target / 60));
                    const timer = setInterval(() => {
                        current += step;
                        if (current >= target) { current = target; clearInterval(timer); }
                        el.textContent = prefix + current.toLocaleString('id-ID') + suffix;
                    }, 25);
                    counterObserver.unobserve(el);
                }
            });
        }, { threshold: 0.5 });
        counters.forEach(el => counterObserver.observe(el));
    }

    // Hero search opens chatbot
    const heroSearch = document.getElementById('heroSearchBtn');
    const heroInput = document.getElementById('heroSearchInput');
    if (heroSearch && heroInput) {
        const openChatWithQuery = () => {
            const query = heroInput.value.trim();
            if (ChatBot && typeof ChatBot.open === 'function') {
                ChatBot.open();
                if (query) {
                    ChatBot.input.value = query;
                    setTimeout(() => ChatBot.send(), 300);
                }
            }
        };
        heroSearch.addEventListener('click', openChatWithQuery);
        heroInput.addEventListener('keypress', (e) => { if (e.key === 'Enter') openChatWithQuery(); });
    }

    // Hero tag clicks
    document.querySelectorAll('.hero-tag').forEach(tag => {
        tag.addEventListener('click', () => {
            if (ChatBot && typeof ChatBot.open === 'function') {
                ChatBot.open();
                ChatBot.input.value = tag.textContent.replace(/^[^\w\s]*\s*/, '');
                setTimeout(() => ChatBot.send(), 300);
            }
        });
    });

    // Filter buttons (jelajahi page)
    const filterBtns = document.querySelectorAll('.filter-btn[data-kategori]');
    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            const kategori = btn.dataset.kategori;
            const url = new URL(window.location);
            if (kategori) { url.searchParams.set('kategori', kategori); } 
            else { url.searchParams.delete('kategori'); }
            window.location = url;
        });
    });
});
