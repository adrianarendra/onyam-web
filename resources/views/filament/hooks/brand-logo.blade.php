<span class="onyam-brand-lockup inline-flex items-center gap-2.5">
    <img
        src="{{ asset(config('onyam.logo_path')) }}"
        alt="Logo {{ config('onyam.nama_usaha') }}"
        class="onyam-brand-img h-9 w-9 rounded-full object-cover border-2 border-espresso bg-white shrink-0"
    >
    <span class="onyam-brand-text inline-flex items-center gap-1.5 leading-none">
        <span class="font-display font-bold text-base tracking-tight text-espresso">{{ config('onyam.nama_usaha') }}</span>
        <span class="rounded-full border border-espresso bg-cocoa-soft px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-cocoa">Admin</span>
    </span>
</span>
