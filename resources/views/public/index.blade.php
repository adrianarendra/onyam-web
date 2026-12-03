@extends('public.layout')

@section('title', $onyam['nama_usaha'] . ' | Pre-Order')

@section('nav_actions')
    <a href="#menu-section" class="hidden sm:inline hover:text-cocoa transition-colors">Menu PO</a>
    <a href="#ulasan" class="hidden sm:inline hover:text-cocoa transition-colors">Ulasan</a>
    <a href="#po-drawer" class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-cocoa text-white text-xs sm:text-sm font-bold hover:bg-cocoa-hover hover:-translate-y-0.5 transition-all duration-200 active:scale-[0.97] whitespace-nowrap">
        <span>Checkout PO</span>
        <span id="badge-count" class="badge-pulse font-mono text-xs bg-espresso text-white px-2 py-0.5 rounded-full">0</span>
    </a>
@endsection

@section('content')
    @php
        $defaultTanggal = old('tanggal_ambil', now()->addDay()->format('Y-m-d'));
        $minTanggal = now()->addDay()->format('Y-m-d');
        $titikAmbil = $onyam['titik_ambil'] ?? [];
        $oldLokasi = old('lokasi_ambil', $titikAmbil[0] ?? '');
        $isCustomLokasi = $oldLokasi !== '' && ! in_array($oldLokasi, $titikAmbil, true);
    @endphp

    <!-- Asymmetric Split Hero -->
    <section class="border-b-2 border-espresso">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-7 lg:py-14 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-10 items-center">
            <div class="lg:col-span-6 space-y-4 sm:space-y-5">
                <h1 class="font-display text-[30px] sm:text-5xl lg:text-6xl font-bold tracking-tight leading-[1.06] text-espresso" data-reveal>
                    {{ $onyam['tagline'] }}.
                </h1>
                <p class="text-sm sm:text-lg text-zinc-700 max-w-[46ch] leading-relaxed" data-reveal data-reveal-delay="1">
                    {{ $onyam['deskripsi'] }}
                </p>
                <div class="flex flex-wrap items-center gap-4 pt-1" data-reveal data-reveal-delay="2">
                    <a href="#menu-section" class="px-6 py-3 rounded-full bg-cocoa text-white text-sm font-bold hover:bg-cocoa-hover hover:-translate-y-0.5 transition-all duration-200 active:scale-[0.95] whitespace-nowrap">
                        Pesan PO
                    </a>
                    <a href="#po-drawer" class="text-xs sm:text-sm font-bold text-espresso underline underline-offset-4 decoration-cocoa-border hover:text-cocoa transition-colors active:opacity-75 whitespace-nowrap">
                        Form Pemesanan
                    </a>
                </div>
            </div>
            <div class="lg:col-span-6" data-reveal data-reveal-delay="1">
                <div class="onyam-lift border-2 border-espresso bg-cocoa-soft overflow-hidden">
                    <div class="relative w-full h-56 sm:h-[275px] bg-[#FAF3EE] flex items-end justify-center overflow-hidden">
                        <img
                            id="mascot-hero-img"
                            src="{{ asset('images/mascot-onyam-hero.jpg') }}"
                            alt="Maskot {{ $onyam['nama_usaha'] }} menyajikan Sandwich dan Nasi Kepal"
                            class="w-full h-full object-contain object-bottom cursor-pointer transition-transform duration-300"
                        >
                        <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full border border-espresso bg-white/95 text-[11px] font-bold text-espresso">
                            {{ $onyam['nama_usaha'] }} Maskot
                        </span>
                    </div>
                    <div class="border-t-2 border-espresso bg-white p-4 sm:p-5 space-y-3">
                        <div class="flex items-center justify-between border-b border-cocoa-border pb-2">
                            <h2 class="font-display text-base sm:text-lg font-bold text-espresso">Informasi Pre-Order</h2>
                            <span class="px-2.5 py-0.5 rounded-full border border-espresso bg-cocoa-soft text-[11px] font-bold text-cocoa">Resmi</span>
                        </div>
                        <dl class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs sm:text-sm">
                            <div>
                                <dt class="font-bold text-espresso text-xs">Jadwal PO</dt>
                                <dd class="text-zinc-700 mt-0.5">{{ implode(' & ', (array) ($onyam['hari_po'] ?? [])) }}</dd>
                            </div>
                            <div>
                                <dt class="font-bold text-espresso text-xs">Batas Pesan / Antar</dt>
                                <dd class="text-zinc-700 font-mono mt-0.5">{{ $onyam['batas_jam_antar'] }} WIB</dd>
                            </div>
                            <div>
                                <dt class="font-bold text-espresso text-xs">Titik Ambil Utama</dt>
                                <dd class="text-zinc-700 mt-0.5 leading-snug">{{ implode(', ', $titikAmbil) }} (delivery sesuai jadwal)</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Category Filter & Editorial Menu List -->
    <section id="menu-section" class="max-w-7xl mx-auto px-4 sm:px-6 py-10 sm:py-14">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6" data-reveal>
            <div>
                <h2 class="font-display text-2xl sm:text-4xl font-bold tracking-tight text-espresso">Menu Pre-Order</h2>
                <p class="text-sm text-zinc-600 mt-1">Pilih porsi yang ingin dipesan untuk jadwal PO terdekat.</p>
            </div>
            <div class="flex flex-wrap gap-2" id="cat-pills">
                <button type="button" data-cat="all" class="cat-pill px-4 py-1.5 rounded-full text-xs font-bold border-2 border-espresso bg-espresso text-white transition-all duration-200 active:scale-[0.96] whitespace-nowrap">Semua</button>
                @foreach($kategoriOptions as $katValue => $katLabel)
                    <button type="button" data-cat="{{ $katValue }}" class="cat-pill px-4 py-1.5 rounded-full text-xs font-bold border-2 border-espresso bg-white text-espresso hover:bg-cocoa-soft transition-all duration-200 active:scale-[0.96] whitespace-nowrap">{{ $katLabel }}</button>
                @endforeach
            </div>
        </div>

        @if($menus->isEmpty())
            <div class="border-2 border-espresso bg-cocoa-soft p-8 text-center">
                <p class="font-display text-lg font-bold text-espresso">Menu Pre-Order belum tersedia saat ini.</p>
                <p class="text-sm text-zinc-600 mt-1">Silakan hubungi admin melalui WhatsApp untuk informasi jadwal PO berikutnya.</p>
            </div>
        @else
            <div id="editorial-list" class="border-2 border-espresso divide-y-2 divide-espresso bg-white">
                @foreach($menus as $menu)
                    @php
                        $oldQty = (int) old('items.' . $menu->id, 0);
                    @endphp
                    <article class="menu-row group p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 sm:gap-6 {{ $oldQty > 0 ? 'is-selected' : '' }}" data-reveal data-reveal-delay="{{ min($loop->index, 3) }}" data-category="{{ $menu->kategori->value }}" data-menu-id="{{ $menu->id }}" data-menu-name="{{ $menu->nama_menu }}" data-menu-price="{{ $menu->harga_jual }}">
                        <div class="flex flex-col sm:flex-row sm:items-center gap-4 sm:gap-6">
                            <div class="w-full sm:w-44 h-44 sm:h-32 overflow-hidden border border-espresso bg-cocoa-soft shrink-0">
                                <img src="{{ $menu->gambar_url }}" alt="{{ $menu->nama_menu }}" class="gs-media-zoom w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.04]">
                            </div>
                            <div class="space-y-1 max-w-lg">
                                <div class="text-xs font-bold text-cocoa">{{ $menu->kategori->getLabel() }}</div>
                                <h3 class="font-display text-lg sm:text-xl font-bold text-espresso">{{ $menu->nama_menu }}</h3>
                                @if($menu->deskripsi)
                                    <p class="text-xs sm:text-sm text-zinc-600 leading-relaxed">{{ $menu->deskripsi }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="flex sm:flex-col items-center sm:items-end justify-between gap-3 shrink-0">
                            <span class="font-mono text-lg font-bold text-espresso whitespace-nowrap">Rp {{ number_format($menu->harga_jual, 0, ',', '.') }}</span>
                            <div class="flex items-center gap-2">
                                <button type="button" data-qty-minus="{{ $menu->id }}" class="w-9 h-9 rounded-full border-2 border-espresso font-bold text-espresso hover:bg-cocoa-soft hover:scale-105 active:scale-90 transition-transform duration-150" aria-label="Kurangi {{ $menu->nama_menu }}">-</button>
                                <input type="number" name="items[{{ $menu->id }}]" form="po-checkout-form" value="{{ $oldQty }}" min="0" max="50" data-qty-input="{{ $menu->id }}" class="w-12 text-center font-mono text-sm font-bold border-2 border-espresso py-1 bg-white text-espresso focus:outline-none focus:border-cocoa transition-colors">
                                <button type="button" data-qty-plus="{{ $menu->id }}" class="w-9 h-9 rounded-full bg-cocoa text-white font-bold hover:bg-cocoa-hover hover:scale-105 active:scale-90 transition-transform duration-150" aria-label="Tambah {{ $menu->nama_menu }}">+</button>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    <!-- Checkout Form & Live Summary -->
    <section id="po-drawer" class="bg-cocoa-soft border-t-2 border-espresso py-10 sm:py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-7 bg-white border-2 border-espresso p-5 sm:p-8 space-y-5" data-reveal>
                <div>
                    <h2 class="font-display text-2xl font-bold text-espresso">Form Pemesanan PO</h2>
                    <p class="text-sm text-zinc-600 mt-1">Isi data pemesan dan titik pengambilan. Tanpa perlu login.</p>
                </div>

                @if($errors->any())
                    <div class="border-2 border-red-700 bg-red-50 p-4 text-xs sm:text-sm text-red-900 space-y-1">
                        <div class="font-bold">Periksa kembali isian pesanan Anda:</div>
                        <ul class="list-disc pl-5 space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form id="po-checkout-form" action="{{ route('po.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label for="nama_pemesan" class="block text-xs font-bold text-espresso">Nama Pemesan</label>
                            <input id="nama_pemesan" name="nama_pemesan" type="text" required maxlength="100" value="{{ old('nama_pemesan') }}" placeholder="Nama Anda" class="w-full px-3.5 py-2.5 text-sm border-2 border-espresso bg-white text-espresso placeholder:text-zinc-400 focus:outline-none focus:border-cocoa">
                            @error('nama_pemesan')
                                <p class="text-xs text-red-700 font-medium">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="space-y-1.5">
                            <label for="no_wa" class="block text-xs font-bold text-espresso">Nomor WhatsApp</label>
                            <input id="no_wa" name="no_wa" type="tel" required value="{{ old('no_wa') }}" placeholder="08xxxxxxxxxx" class="w-full px-3.5 py-2.5 text-sm border-2 border-espresso bg-white text-espresso placeholder:text-zinc-400 focus:outline-none focus:border-cocoa">
                            @error('no_wa')
                                <p class="text-xs text-red-700 font-medium">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label for="tanggal_ambil" class="block text-xs font-bold text-espresso">Tanggal Ambil / Antar</label>
                            <input id="tanggal_ambil" name="tanggal_ambil" type="date" required min="{{ $minTanggal }}" value="{{ $defaultTanggal }}" class="w-full px-3.5 py-2.5 text-sm border-2 border-espresso bg-white text-espresso focus:outline-none focus:border-cocoa">
                            @error('tanggal_ambil')
                                <p class="text-xs text-red-700 font-medium">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="space-y-1.5">
                            <label for="metode_pembayaran" class="block text-xs font-bold text-espresso">Metode Pembayaran</label>
                            <select id="metode_pembayaran" name="metode_pembayaran" class="w-full px-3.5 py-2.5 text-sm border-2 border-espresso bg-white text-espresso focus:outline-none focus:border-cocoa">
                                @foreach($metodeOptions as $val => $label)
                                    <option value="{{ $val }}" @selected(old('metode_pembayaran', 'qris') === $val)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('metode_pembayaran')
                                <p class="text-xs text-red-700 font-medium">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label for="lokasi_select" class="block text-xs font-bold text-espresso">Lokasi Pengambilan / Antar</label>
                        <select id="lokasi_select" class="w-full px-3.5 py-2.5 text-sm border-2 border-espresso bg-white text-espresso focus:outline-none focus:border-cocoa">
                            @foreach($titikAmbil as $titik)
                                <option value="{{ $titik }}" @selected(! $isCustomLokasi && $oldLokasi === $titik)>{{ $titik }}</option>
                            @endforeach
                            <option value="__custom__" @selected($isCustomLokasi)>Delivery / Lokasi Lainnya (Tulis Manual)</option>
                        </select>
                        <input id="lokasi_ambil" name="lokasi_ambil" type="text" required maxlength="100" value="{{ $oldLokasi }}" placeholder="Contoh: Delivery ke Gedung FMIPA UNESA / patokan lokasi" class="{{ $isCustomLokasi ? '' : 'hidden' }} mt-2 w-full px-3.5 py-2.5 text-sm border-2 border-espresso bg-white text-espresso placeholder:text-zinc-400 focus:outline-none focus:border-cocoa">
                        <p class="text-xs text-zinc-600">Titik ambil utama tersedia di daftar. Pengantaran (delivery) menyesuaikan ketersediaan pada hari terkait.</p>
                        @error('lokasi_ambil')
                            <p class="text-xs text-red-700 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-1.5">
                        <label for="catatan" class="block text-xs font-bold text-espresso">Catatan (Opsional)</label>
                        <textarea id="catatan" name="catatan" rows="2" maxlength="500" placeholder="Contoh: ambil sebelum pukul {{ $onyam['batas_jam_antar'] }}" class="w-full px-3.5 py-2.5 text-sm border-2 border-espresso bg-white text-espresso placeholder:text-zinc-400 focus:outline-none focus:border-cocoa">{{ old('catatan') }}</textarea>
                        @error('catatan')
                            <p class="text-xs text-red-700 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="bg-cocoa-soft border-2 border-cocoa p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <div class="text-xs font-bold text-cocoa">Estimasi Total Bayar</div>
                            <div id="live-total" class="font-mono text-2xl font-bold text-espresso inline-block">Rp 0</div>
                        </div>
                        <button id="po-submit-btn" type="submit" class="px-6 py-3 rounded-full bg-cocoa text-white text-sm font-bold hover:bg-cocoa-hover hover:-translate-y-0.5 transition-all duration-200 active:scale-[0.97] whitespace-nowrap disabled:opacity-70 disabled:cursor-wait">
                            Kirim Pre-Order
                        </button>
                    </div>
                </form>
            </div>

            <!-- Live Ringkasan Keranjang -->
            <aside class="lg:col-span-5 bg-white border-2 border-espresso p-5 sm:p-8 space-y-5 lg:sticky lg:top-24" data-reveal>
                <div class="flex items-center justify-between border-b-2 border-espresso pb-3">
                    <h3 class="font-display text-lg font-bold text-espresso">Ringkasan Pesanan</h3>
                    <span class="font-mono text-xs px-2.5 py-1 rounded-full bg-cocoa-soft border border-espresso font-bold text-espresso">Pre-Order</span>
                </div>
                <div id="live-cart-list" class="space-y-2 text-sm text-zinc-700">
                    <p class="text-zinc-500">Pilih minimal 1 menu di daftar atas untuk melihat rincian.</p>
                </div>
                <div class="pt-3 border-t border-zinc-200 text-xs text-zinc-600 space-y-1">
                    <div>Jadwal PO: {{ implode(' & ', (array) ($onyam['hari_po'] ?? [])) }}</div>
                    <div>Batas pesan / antar: {{ $onyam['batas_jam_antar'] }} WIB</div>
                </div>
            </aside>
        </div>
    </section>

    <!-- Asymmetric 1+2 Kesan Pelanggan (Sesuai Permintaan Mitra) -->
    <section id="ulasan" class="bg-white border-t-2 border-espresso py-12 sm:py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="max-w-xl mb-8" data-reveal>
                <h2 class="font-display text-2xl sm:text-3xl font-bold tracking-tight text-espresso">Kesan Pelanggan</h2>
                <p class="text-sm text-zinc-600 mt-1">Cerita dari pembeli {{ $onyam['nama_usaha'] }} di lingkungan kampus.</p>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
                <blockquote class="onyam-lift lg:col-span-6 bg-cocoa-soft border-2 border-espresso p-6 sm:p-8 flex flex-col justify-between" data-reveal>
                    <p class="text-base sm:text-lg font-medium text-espresso leading-relaxed">
                        "Anak praktikum pasti paham, pagi udah buru-buru dan belum sempat makan. D.Onyam praktis banget buat sarapan di kampus. Next order lagi!"
                    </p>
                    <footer class="mt-6 pt-4 border-t border-cocoa-border text-xs font-bold text-cocoa">Mahasiswa FMIPA UNESA</footer>
                </blockquote>
                <div class="lg:col-span-6 flex flex-col gap-5">
                    <blockquote class="onyam-lift bg-white border-2 border-espresso p-5 flex-1 flex flex-col justify-between" data-reveal data-reveal-delay="1">
                        <p class="text-sm text-zinc-700 leading-relaxed">"Jujur awalnya penasaran doang, eh ternyata enak. Rotinya lembut, isinya juga banyak. Worth it buat jadi temen ngampus."</p>
                        <footer class="mt-4 pt-3 border-t border-zinc-200 text-xs font-bold text-espresso">Pembeli Sandwich</footer>
                    </blockquote>
                    <blockquote class="onyam-lift bg-white border-2 border-espresso p-5 flex-1 flex flex-col justify-between" data-reveal data-reveal-delay="2">
                        <p class="text-sm text-zinc-700 leading-relaxed">"Cocok banget buat sarapan sebelum praktikum! Nggak ribet, tinggal makan, rasanya enak. Sat set banget."</p>
                        <footer class="mt-4 pt-3 border-t border-zinc-200 text-xs font-bold text-espresso">Mahasiswa UNESA</footer>
                    </blockquote>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    (function () {
        const formatRp = (n) => 'Rp ' + Number(n).toLocaleString('id-ID');
        const rows = Array.from(document.querySelectorAll('.menu-row'));
        const badgeCount = document.getElementById('badge-count');
        const liveTotal = document.getElementById('live-total');
        const liveList = document.getElementById('live-cart-list');
        const checkoutForm = document.getElementById('po-checkout-form');
        const submitBtn = document.getElementById('po-submit-btn');
        let lastTotalQty = null;

        function triggerPop(el) {
            if (window.onyamPop) {
                window.onyamPop(el);
            }
        }

        function recalc() {
            let totalQty = 0;
            let totalPrice = 0;
            const summaryItems = [];

            rows.forEach((row) => {
                const input = row.querySelector('[data-qty-input]');
                const qty = Math.max(0, Math.min(50, parseInt(input.value || '0', 10) || 0));
                if (String(qty) !== input.value) {
                    input.value = String(qty);
                }
                row.classList.toggle('is-selected', qty > 0);
                if (qty > 0) {
                    const name = row.dataset.menuName;
                    const price = parseInt(row.dataset.menuPrice, 10) || 0;
                    const sub = qty * price;
                    totalQty += qty;
                    totalPrice += sub;
                    summaryItems.push(`<div class="flex justify-between gap-2"><span>${qty}x ${name}</span><span class="font-mono font-bold whitespace-nowrap">${formatRp(sub)}</span></div>`);
                }
            });

            if (badgeCount) {
                badgeCount.textContent = String(totalQty);
                badgeCount.classList.toggle('has-items', totalQty > 0);
            }
            if (liveTotal) {
                liveTotal.textContent = formatRp(totalPrice);
            }
            if (lastTotalQty !== null && lastTotalQty !== totalQty) {
                triggerPop(badgeCount);
                triggerPop(liveTotal);
            }
            lastTotalQty = totalQty;

            if (liveList) {
                liveList.innerHTML = summaryItems.length
                    ? summaryItems.join('')
                    : '<p class="text-zinc-500">Pilih minimal 1 menu di daftar atas untuk melihat rincian.</p>';
            }
        }

        rows.forEach((row) => {
            const id = row.dataset.menuId;
            const input = row.querySelector(`[data-qty-input="${id}"]`);
            const minus = row.querySelector(`[data-qty-minus="${id}"]`);
            const plus = row.querySelector(`[data-qty-plus="${id}"]`);

            if (minus) {
                minus.addEventListener('click', () => {
                    input.value = String(Math.max(0, (parseInt(input.value || '0', 10) || 0) - 1));
                    triggerPop(minus);
                    triggerPop(input);
                    recalc();
                });
            }
            if (plus) {
                plus.addEventListener('click', () => {
                    input.value = String(Math.min(50, (parseInt(input.value || '0', 10) || 0) + 1));
                    triggerPop(plus);
                    triggerPop(input);
                    recalc();
                });
            }
            if (input) {
                input.addEventListener('input', recalc);
            }
        });

        const pills = document.querySelectorAll('.cat-pill');
        pills.forEach((pill) => {
            pill.addEventListener('click', () => {
                triggerPop(pill);
                const selected = pill.dataset.cat;
                pills.forEach((p) => {
                    const active = p.dataset.cat === selected;
                    p.className = active
                        ? 'cat-pill px-4 py-1.5 rounded-full text-xs font-bold border-2 border-espresso bg-espresso text-white transition-all duration-200 active:scale-[0.96] whitespace-nowrap'
                        : 'cat-pill px-4 py-1.5 rounded-full text-xs font-bold border-2 border-espresso bg-white text-espresso hover:bg-cocoa-soft transition-all duration-200 active:scale-[0.96] whitespace-nowrap';
                });
                const visibleRows = [];
                rows.forEach((row) => {
                    const hide = selected !== 'all' && row.dataset.category !== selected;
                    row.classList.toggle('hidden', hide);
                    row.classList.remove('is-filter-enter');
                    if (!hide) {
                        row.setAttribute('data-reveal', 'visible');
                        visibleRows.push(row);
                    }
                });

                if (visibleRows.length && window.gsap && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                    window.gsap.killTweensOf(visibleRows);
                    window.gsap.fromTo(
                        visibleRows,
                        { opacity: 0, y: 12 },
                        { opacity: 1, y: 0, duration: 0.34, stagger: 0.05, ease: 'power2.out', clearProps: 'transform,opacity' }
                    );
                } else {
                    visibleRows.forEach((row, idx) => {
                        void row.offsetWidth;
                        row.style.animationDelay = `${Math.min(idx * 45, 180)}ms`;
                        row.classList.add('is-filter-enter');
                    });
                }

                if (window.ScrollTrigger) {
                    window.ScrollTrigger.refresh();
                }
            });
        });

        const lokasiSelect = document.getElementById('lokasi_select');
        const lokasiInput = document.getElementById('lokasi_ambil');
        if (lokasiSelect && lokasiInput) {
            lokasiSelect.addEventListener('change', () => {
                if (lokasiSelect.value === '__custom__') {
                    lokasiInput.classList.remove('hidden');
                    lokasiInput.value = '';
                    lokasiInput.focus();
                } else {
                    lokasiInput.classList.add('hidden');
                    lokasiInput.value = lokasiSelect.value;
                }
            });
        }

        if (checkoutForm && submitBtn) {
            checkoutForm.addEventListener('submit', () => {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Mengirim Pre-Order...';
            });
        }

        const mascotImg = document.getElementById('mascot-hero-img');
        if (mascotImg && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            window.addEventListener('DOMContentLoaded', () => {
                if (!window.gsap) return;
                window.gsap.to(mascotImg, {
                    y: -4,
                    duration: 2.1,
                    repeat: -1,
                    yoyo: true,
                    ease: 'sine.inOut',
                });
            });
            mascotImg.addEventListener('click', () => {
                if (window.onyamPop) window.onyamPop(mascotImg);
            });
        }

        recalc();
    })();
</script>
@endpush
