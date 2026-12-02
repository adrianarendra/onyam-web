<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', ($onyam['nama_usaha'] ?? 'D.ONYAM') . ' - Pre-Order')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=JetBrains+Mono:wght@500;700&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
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
                <img src="{{ asset($onyam['logo_path']) }}" alt="Logo {{ $onyam['nama_usaha'] }}" class="w-9 h-9 rounded-full object-cover border border-espresso bg-white">
                <div class="leading-tight">
                    <span class="font-display font-bold text-base sm:text-lg tracking-tight text-espresso block">{{ $onyam['nama_usaha'] }}</span>
                    <span class="hidden sm:block text-[11px] text-zinc-600">Pre-Order Resmi</span>
                </div>
            </a>

            <nav class="flex items-center gap-4 sm:gap-6 text-sm font-medium">
                @yield('nav_actions')
            </nav>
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

                const inView = [];
                const belowFold = [];
                const vh = window.innerHeight || document.documentElement.clientHeight;

                revealEls.forEach((el) => {
                    el.setAttribute('data-reveal', 'gsap');
                    const rect = el.getBoundingClientRect();
                    if (rect.top < vh * 0.92) {
                        inView.push(el);
                    } else {
                        belowFold.push(el);
                    }
                });

                if (inView.length) {
                    gsap.fromTo(
                        inView,
                        { opacity: 0, y: 18 },
                        {
                            opacity: 1,
                            y: 0,
                            duration: 0.55,
                            stagger: 0.08,
                            ease: 'power3.out',
                            clearProps: 'transform,opacity',
                            onComplete: () => inView.forEach((el) => el.setAttribute('data-reveal', 'visible')),
                        }
                    );
                }

                belowFold.forEach((el) => {
                    const delayIdx = parseInt(el.dataset.revealDelay || '0', 10) || 0;
                    gsap.fromTo(
                        el,
                        { opacity: 0, y: 20 },
                        {
                            opacity: 1,
                            y: 0,
                            duration: 0.5,
                            delay: delayIdx * 0.07,
                            ease: 'power3.out',
                            clearProps: 'transform,opacity',
                            scrollTrigger: {
                                trigger: el,
                                start: 'top 90%',
                                once: true,
                            },
                            onComplete: () => el.setAttribute('data-reveal', 'visible'),
                        }
                    );
                });

                return;
            }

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
