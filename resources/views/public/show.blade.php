@extends('public.layout')

@section('title', 'Bukti PO ' . $order->kode_po . ' | ' . $onyam['nama_usaha'])

@section('nav_actions')
    <a href="{{ route('beranda') }}" class="px-4 py-1.5 rounded-full border-2 border-espresso text-xs sm:text-sm font-bold text-espresso hover:bg-cocoa-soft whitespace-nowrap">
        Kembali ke Menu
    </a>
@endsection

@section('content')
    <section class="max-w-2xl mx-auto px-4 sm:px-6 py-8 sm:py-14">
        <div class="border-2 border-espresso bg-white p-5 sm:p-8 space-y-6" data-reveal>
            <!-- Header Kode PO -->
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <span class="inline-block font-mono text-xs font-bold px-3 py-1 rounded-full bg-cocoa-soft border border-cocoa text-cocoa">
                        Pre-Order Tercatat
                    </span>
                    <h1 class="font-mono text-2xl sm:text-3xl font-bold text-espresso mt-2">{{ $order->kode_po }}</h1>
                </div>
                <button type="button" id="copy-kode-po" data-kode="{{ $order->kode_po }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full border-2 border-espresso bg-white text-xs font-bold text-espresso hover:bg-cocoa-soft transition-all duration-150 active:scale-[0.95] whitespace-nowrap">
                    <i class="ti ti-copy text-sm"></i>
                    <span id="copy-kode-label">Salin Kode</span>
                </button>
            </div>

            <!-- QRIS Statis & Nominal Pas (di bawah Kode PO, di atas Belum Bayar) -->
            @if($order->metode_pembayaran === \App\Enums\MetodePembayaran::Qris)
                <div class="onyam-lift bg-cocoa-soft border-2 border-espresso p-5 flex flex-col items-center text-center space-y-3" data-reveal data-reveal-delay="1">
                    <div class="font-display text-base font-bold text-espresso">QRIS {{ $onyam['nama_usaha'] }}</div>

                    @if($qrisExists)
                        <img src="{{ asset($onyam['qris_path']) }}" alt="QRIS {{ $onyam['nama_usaha'] }}" class="gs-media-zoom w-full max-w-[240px] h-auto block bg-white border-2 border-espresso">
                    @else
                        <div class="w-48 h-48 bg-white border-2 border-dashed border-espresso flex flex-col items-center justify-center p-4">
                            <i class="ti ti-qrcode text-6xl text-espresso"></i>
                            <span class="text-xs font-bold text-espresso mt-2">Ilustrasi QRIS Statis</span>
                        </div>
                    @endif

                    <div class="pt-1 space-y-1">
                        <div class="text-xs font-bold text-cocoa">Total Nominal Pembayaran</div>
                        <div class="font-mono text-3xl font-bold text-espresso">{{ $totalFormatted }}</div>
                        <p class="text-xs text-zinc-700 leading-relaxed max-w-md">
                            Bayar tepat sesuai nominal di atas agar admin mudah mencocokkan pesanan Anda. QRIS ditampilkan sebagai alat bantu pembayaran statis, bukan gateway pembayaran otomatis. Setelah scan, klik Konfirmasi ke Admin.
                        </p>
                    </div>
                </div>
            @else
                <div class="onyam-lift bg-cocoa-soft border-2 border-cocoa p-4 space-y-1" data-reveal data-reveal-delay="1">
                    <div class="text-xs font-bold text-cocoa">Total Nominal Pembayaran</div>
                    <div class="font-mono text-3xl font-bold text-espresso">{{ $totalFormatted }}</div>
                    <p class="text-xs text-zinc-700">Bayar tepat sesuai nominal di atas agar admin mudah mencocokkan pesanan Anda.</p>
                </div>
            @endif

            <!-- Status Pembayaran & Rincian PO -->
            <div class="border-y-2 border-espresso py-4 space-y-2.5 text-sm" data-reveal data-reveal-delay="2">
                <div class="flex items-center justify-between gap-4">
                    <span class="text-zinc-600">Status Pembayaran</span>
                    <span class="font-mono text-xs font-bold px-3 py-1 rounded-full border-2 border-espresso bg-white text-espresso">
                        {{ $order->status_pembayaran->getLabel() }}
                    </span>
                </div>
                <div class="flex justify-between gap-4">
                    <span class="text-zinc-600">Nama Pemesan</span>
                    <span class="font-bold text-espresso text-right">{{ $order->nama_pemesan }}</span>
                </div>
                <div class="flex justify-between gap-4">
                    <span class="text-zinc-600">WhatsApp</span>
                    <span class="font-mono font-medium text-espresso text-right">{{ $order->no_wa_tersamar }}</span>
                </div>
                <div class="flex justify-between gap-4">
                    <span class="text-zinc-600">Tanggal Ambil / Antar</span>
                    <span class="font-medium text-espresso text-right">{{ $order->tanggal_ambil->translatedFormat('d M Y') }}</span>
                </div>
                <div class="flex justify-between gap-4">
                    <span class="text-zinc-600">Lokasi</span>
                    <span class="font-medium text-espresso text-right">{{ $order->lokasi_ambil }}</span>
                </div>
                <div class="flex justify-between gap-4">
                    <span class="text-zinc-600">Metode Bayar</span>
                    <span class="font-bold text-espresso text-right">{{ $order->metode_pembayaran->getLabel() }}</span>
                </div>
                @if($order->catatan)
                    <div class="flex justify-between gap-4">
                        <span class="text-zinc-600">Catatan</span>
                        <span class="text-zinc-700 text-right">{{ $order->catatan }}</span>
                    </div>
                @endif
            </div>

            <!-- Rincian Menu Dipesan -->
            <div class="space-y-2">
                <div class="text-xs font-bold text-espresso">Rincian Menu Dipesan</div>
                <div class="space-y-1.5 text-sm text-zinc-700">
                    @foreach($order->items as $item)
                        <div class="flex justify-between gap-3">
                            <span>{{ $item->qty }}x {{ $item->menu?->nama_menu ?? 'Menu' }} (Rp {{ number_format($item->harga_satuan, 0, ',', '.') }})</span>
                            <span class="font-mono font-bold text-espresso whitespace-nowrap">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Aksi -->
            <div class="flex flex-wrap items-center gap-3 pt-1">
                <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-cocoa text-white text-sm font-bold hover:bg-cocoa-hover hover:-translate-y-0.5 transition-all duration-200 active:scale-[0.97] whitespace-nowrap">
                    <i class="ti ti-brand-whatsapp text-lg"></i>
                    <span>Konfirmasi ke Admin</span>
                </a>
                <a href="{{ route('beranda') }}" class="px-5 py-3 rounded-full border-2 border-espresso text-sm font-bold text-espresso hover:bg-cocoa-soft transition-all duration-150 active:scale-[0.97] whitespace-nowrap">
                    Pesan Lagi
                </a>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    (function () {
        const copyBtn = document.getElementById('copy-kode-po');
        const copyLabel = document.getElementById('copy-kode-label');
        if (!copyBtn || !copyLabel) return;

        copyBtn.addEventListener('click', async () => {
            const kode = copyBtn.dataset.kode || '';
            try {
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    await navigator.clipboard.writeText(kode);
                }
                copyLabel.textContent = 'Tersalin!';
                if (window.onyamPop) {
                    window.onyamPop(copyBtn);
                }
                copyBtn.classList.add('bg-cocoa-soft');
                setTimeout(() => {
                    copyLabel.textContent = 'Salin Kode';
                    copyBtn.classList.remove('bg-cocoa-soft');
                }, 1600);
            } catch (e) {
                copyLabel.textContent = kode;
            }
        });
    })();
</script>
@endpush
