<div class="relative min-h-screen overflow-hidden bg-ivory">
    <style>
        @keyframes linkRise {
            from { opacity: 0; transform: translateY(14px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .link-rise { animation: linkRise .6s cubic-bezier(.2,.7,.2,1) backwards; }
        @media (prefers-reduced-motion: reduce) {
            .link-rise { animation: none; }
        }
    </style>

    {{-- Hiasan latar --}}
    <div class="pointer-events-none absolute -top-24 -right-24 h-72 w-72 rounded-full bg-gold/15 blur-3xl"></div>
    <div class="pointer-events-none absolute top-1/2 -left-32 h-80 w-80 rounded-full bg-forest/10 blur-3xl"></div>

    <div class="relative mx-auto w-full max-w-md px-5 py-12 md:max-w-xl md:py-16 lg:max-w-2xl">

        {{-- Header --}}
        <header class="link-rise flex flex-col items-center text-center">
            <div class="rounded-full bg-white p-4 shadow-lg ring-1 ring-gold/30">
                <img src="{{ asset('images/logoKlinik3D.svg') }}"
                     alt="Klinik Dokter L"
                     class="h-20 w-20 object-contain">
            </div>

            <h1 class="mt-5 font-fraunces text-3xl font-medium tracking-tight text-forest">
                Klinik Dokter L
            </h1>

            <div class="mt-3 flex items-center gap-3">
                <span class="h-px w-10 bg-gradient-to-r from-transparent to-gold"></span>
                <span class="h-1.5 w-1.5 rotate-45 bg-gold"></span>
                <span class="h-px w-10 bg-gradient-to-l from-transparent to-gold"></span>
            </div>

            <p class="mt-3 text-sm text-charcoal/60">Hubungi dan temukan kami di sini</p>
        </header>

        {{-- Daftar link --}}
        <nav class="mt-9 space-y-4" aria-label="Tautan Klinik Dokter L">
            @forelse ($links as $link)
                <a href="{{ $link->url }}" target="_blank" rel="noopener noreferrer"
                   style="animation-delay: {{ 150 + $loop->index * 70 }}ms"
                   class="link-rise group relative flex items-center gap-4 overflow-hidden rounded-2xl
                          bg-gradient-to-br from-forest to-forest/85 px-4 py-3.5 text-ivory
                          shadow-lg shadow-forest/25 ring-1 ring-gold/40
                          transition duration-300
                          hover:-translate-y-1 hover:shadow-xl hover:shadow-forest/30 hover:ring-gold
                          active:scale-[0.98]
                          before:absolute before:inset-y-0 before:-left-full before:w-1/2
                          before:-skew-x-12 before:bg-gradient-to-r
                          before:from-transparent before:via-white/20 before:to-transparent
                          before:transition-all before:duration-700 hover:before:left-[150%]">

                    <span class="relative flex h-11 w-11 shrink-0 items-center justify-center rounded-full
                                 bg-ivory text-forest shadow-inner ring-1 ring-white/40
                                 transition duration-300 group-hover:scale-110">
                        <i class="{{ $link->icon ?: 'fa-solid fa-link' }} text-lg" aria-hidden="true"></i>
                    </span>

                    <span class="relative flex-1 text-center font-medium tracking-wide">{{ $link->text }}</span>

                    <span class="relative flex w-11 shrink-0 justify-end">
                        <span class="flex h-7 w-7 items-center justify-center rounded-full
                                     bg-white/15 text-ivory transition duration-300
                                     group-hover:translate-x-0.5 group-hover:bg-ivory group-hover:text-forest">
                            <i class="fa-solid fa-arrow-right text-[11px]" aria-hidden="true"></i>
                        </span>
                    </span>
                </a>
            @empty
                <p class="text-center text-sm text-charcoal/50">Belum ada link.</p>
            @endforelse
        </nav>

        {{-- Footer --}}
        <footer class="mt-12 text-center text-xs text-charcoal/40">
            &copy; {{ date('Y') }} Klinik Dokter L
        </footer>
    </div>
</div>