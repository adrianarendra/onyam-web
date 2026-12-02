<div class="mt-auto border-t-2 border-espresso pt-4">
    <a
        href="{{ route('beranda') }}"
        target="_blank"
        rel="noopener"
        title="Lihat halaman publik"
        class="flex items-center gap-x-3 rounded-full border-2 border-espresso bg-white px-3 py-2 text-sm font-bold text-espresso transition hover:bg-cocoa hover:text-white"
    >
        <x-filament::icon icon="heroicon-o-arrow-top-right-on-square" class="size-5 shrink-0" />
        <span x-show="$store.sidebar.isOpen">Lihat halaman publik</span>
    </a>
</div>
