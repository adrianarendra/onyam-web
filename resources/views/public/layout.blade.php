<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', ($onyam['nama_usaha'] ?? 'D.ONYAM') . ' - Pre-Order')</title>
    <link rel="icon" type="image/png" href="{{ asset($onyam['logo_path'] ?? config('onyam.logo_path')) }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=JetBrains+Mono:wght@500;700&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/lenis@1.1.20/dist/lenis.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.7/dist/gsap.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.7/dist/ScrollTrigger.min.js" defer></script>
    <script>
        if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            document.documentElement.classList.add('js-motion');
        }
    </script>
</head>
<body class="bg-white text-espresso font-sans min-h-[100dvh] antialiased flex flex-col">

    <header class="sticky top-0 z-40 bg-white border-b-2 border-espresso h-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 h-full flex items-center justify-between gap-3">
            <a href="{{ route('beranda') }}" class="flex items-center gap-2.5 sm:gap-3 shrink-0">
                <img src="{{ asset($onyam['logo_path']) }}" alt="Logo {{ $onyam['nama_usaha'] }}" class="w-9 h-9 rounded-full object-cover border-2 border-espresso bg-white">
                <div class="leading-tight">
                    <span class="font-display font-bold text-base sm:text-lg tracking-tight text-espresso block">{{ $onyam['nama_usaha'] }}</span>
                </div>
            </a>

            <nav class="flex items-center gap-4 sm:gap-6 text-sm font-medium">
                @yield('nav_actions')
            </nav>
        </div>
        <div aria-hidden="true" class="absolute inset-x-0 bottom-0 h-[3px] bg-cocoa-border/50 overflow-hidden pointer-events-none">
            <div id="scroll-progress" class="scroll-progress-bar h-full w-full bg-cocoa"></div>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="border-t-2 border-espresso bg-cocoa-soft py-6 px-4 sm:px-6">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-xs font-medium text-espresso">
            <div class="flex items-center gap-2.5">
                <img src="{{ asset($onyam['logo_path']) }}" alt="{{ $onyam['nama_usaha'] }}" class="w-6 h-6 rounded-full object-cover border border-espresso bg-white">
                <span>{{ $onyam['nama_usaha'] }} | {{ $onyam['tagline'] }}</span>
            </div>
            <div class="flex flex-wrap items-center gap-4 text-zinc-700">
                <a href="{{ $onyam['instagram'] }}" target="_blank" rel="noopener" class="hover:text-cocoa underline underline-offset-4">Instagram</a>
                <a href="{{ $onyam['tiktok'] }}" target="_blank" rel="noopener" class="hover:text-cocoa underline underline-offset-4">TikTok</a>
                <a href="https://wa.me/{{ $onyam['whatsapp_admin'] }}" target="_blank" rel="noopener" class="hover:text-cocoa underline underline-offset-4">WhatsApp Admin</a>
            </div>
        </div>
    </footer>

    <script>
        window.onyamPop = function (el) {
            if (!el) return;
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            if (window.gsap) {
                window.gsap.fromTo(el, { scale: 0.86 }, { scale: 1, duration: 0.34, ease: 'back.out(2.2)', clearProps: 'transform' });
                return;
            }
            el.classList.remove('is-pop');
            void el.offsetWidth;
            el.classList.add('is-pop');
        };

        window.addEventListener('DOMContentLoaded', function () {
            const revealEls = Array.from(document.querySelectorAll('[data-reveal]'));
            const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            if (reduced) {
                revealEls.forEach((el) => el.setAttribute('data-reveal', 'visible'));
                return;
            }

            if (window.gsap && window.ScrollTrigger) {
                const gsap = window.gsap;
                gsap.registerPlugin(window.ScrollTrigger);

                let lenis = null;
                if (window.Lenis) {
                    lenis = new window.Lenis({
                        duration: 1.05,
                        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
                        smoothWheel: true,
                    });
                    window.onyamLenis = lenis;
                    lenis.on('scroll', window.ScrollTrigger.update);
                    gsap.ticker.add((time) => {
                        lenis.raf(time * 1000);
                    });
                    gsap.ticker.lagSmoothing(0);
                }

                document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
                    anchor.addEventListener('click', (e) => {
                        const targetId = anchor.getAttribute('href');
                        if (!targetId || targetId === '#') return;
                        const targetEl = document.querySelector(targetId);
                        if (!targetEl) return;
                        e.preventDefault();
                        if (lenis) {
                            lenis.scrollTo(targetEl, { offset: -72, duration: 0.9 });
                        } else {
                            targetEl.scrollIntoView({ behavior: 'smooth' });
                        }
                    });
                });

                const progressBar = document.getElementById('scroll-progress');
                if (progressBar) {
                    gsap.to(progressBar, {
                        scaleX: 1,
                        ease: 'none',
                        scrollTrigger: {
                            trigger: document.documentElement,
                            start: 'top top',
                            end: 'bottom bottom',
                            scrub: 0.15,
                        },
                    });
                }

                const inView = [];
                const belowFold = [];
                const vh = window.innerHeight || document.documentElement.clientHeight;

                gsap.set(revealEls, { opacity: 0, y: 22 });
                revealEls.forEach((el) => {
                    el.setAttribute('data-reveal', 'visible');
                    const rect = el.getBoundingClientRect();
                    if (rect.top < vh * 0.92) {
                        inView.push(el);
                    } else {
                        belowFold.push(el);
                    }
                });

                if (inView.length) {
                    gsap.to(inView, {
                        opacity: 1,
                        y: 0,
                        duration: 0.55,
                        stagger: 0.09,
                        ease: 'power3.out',
                        clearProps: 'transform,opacity',
                    });
                }

                belowFold.forEach((el) => {
                    const delayIdx = parseInt(el.dataset.revealDelay || '0', 10) || 0;
                    gsap.to(el, {
                        opacity: 1,
                        y: 0,
                        duration: 0.55,
                        delay: delayIdx * 0.06,
                        ease: 'power3.out',
                        clearProps: 'transform,opacity',
                        scrollTrigger: {
                            trigger: el,
                            start: 'top 86%',
                            once: true,
                        },
                    });

                    const media = el.querySelector('.gs-media-zoom');
                    if (media) {
                        gsap.fromTo(
                            media,
                            { scale: 1.09 },
                            {
                                scale: 1,
                                duration: 0.75,
                                ease: 'power2.out',
                                clearProps: 'transform',
                                scrollTrigger: {
                                    trigger: el,
                                    start: 'top 86%',
                                    once: true,
                                },
                            }
                        );
                    }
                });

                return;
            }

            document.documentElement.classList.add('js-css-reveal');

            if (!('IntersectionObserver' in window)) {
                revealEls.forEach((el) => el.setAttribute('data-reveal', 'visible'));
                return;
            }

            const io = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.setAttribute('data-reveal', 'visible');
                        io.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1, rootMargin: '0px 0px -24px 0px' });

            revealEls.forEach((el) => io.observe(el));
        });
    </script>
    @stack('scripts')
</body>
</html>
