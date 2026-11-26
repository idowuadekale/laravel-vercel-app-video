<div x-show="giveOpen" x-cloak class="fixed inset-0 z-50 grid place-items-center p-4" role="dialog" aria-modal="true" aria-labelledby="give-title">
    <div class="absolute inset-0 bg-brand-950/70 backdrop-blur-sm" @click="giveOpen = false" x-show="giveOpen" x-transition.opacity></div>
    <div x-show="giveOpen" x-transition:enter="transition duration-200 ease-out" x-transition:enter-start="translate-y-4 scale-95 opacity-0"
        x-transition:enter-end="translate-y-0 scale-100 opacity-100"
        class="relative w-full max-w-md rounded-3xl bg-white p-7 shadow-2xl sm:p-9">
        <button type="button" @click="giveOpen = false" class="absolute right-4 top-4 grid h-9 w-9 place-items-center rounded-full text-brand-900/60 hover:bg-brand-50 hover:text-brand-900" aria-label="Close">
            <x-icon name="close" class="h-5 w-5" />
        </button>
        <span class="grid h-12 w-12 place-items-center rounded-2xl bg-gold-300/40 text-gold-600"><x-icon name="gift" class="h-6 w-6" /></span>
        <h3 id="give-title" class="mt-5 text-2xl font-semibold text-brand-950">Support the Fellowship</h3>
        <p class="mt-2 text-sm leading-relaxed text-brand-950/70">Your giving helps us grow and reach more lives. Thank you!</p>

        <div class="mt-6 space-y-3">
            @foreach ([['Account name', 'Cherubim & Seraphim Unification'], ['Account number', '0504029090'], ['Bank', 'Sterling Bank']] as [$label, $value])
                <div x-data="{ copied: false }" class="flex items-center justify-between gap-3 rounded-2xl bg-brand-50 px-4 py-3">
                    <div class="min-w-0">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-brand-700/70">{{ $label }}</p>
                        <p class="truncate font-semibold text-brand-950">{{ $value }}</p>
                    </div>
                    <button type="button"
                        @click="navigator.clipboard.writeText(@js($value)); copied = true; setTimeout(() => copied = false, 2000)"
                        class="shrink-0 rounded-xl p-2 text-brand-700 transition hover:bg-white" aria-label="Copy {{ $label }}">
                        <x-icon name="copy" x-show="!copied" />
                        <span x-show="copied" x-cloak class="text-xs font-semibold text-emerald-600">Copied</span>
                    </button>
                </div>
            @endforeach
        </div>

        <p class="mt-6 border-t border-brand-900/10 pt-5 text-sm italic leading-relaxed text-brand-950/65">
            &ldquo;Each one must give as he has decided in his heart&hellip; for God loves a cheerful giver.&rdquo; &mdash; 2 Corinthians 9:7
        </p>
    </div>
</div>
