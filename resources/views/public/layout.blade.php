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
        (function () {
            const revealEls = document.querySelectorAll('[data-reveal]');
            if (!revealEls.length) return;

            if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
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
        })();
    </script>
    @stack('scripts')
</body>
</html>
