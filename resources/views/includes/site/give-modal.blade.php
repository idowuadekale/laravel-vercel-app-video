<div x-show="giveOpen" x-cloak class="fixed inset-0 z-50 grid place-items-center p-4" role="dialog" aria-modal="true" aria-labelledby="give-title">
    <div class="absolute inset-0 bg-brand-950/70 backdrop-blur-sm" @click="giveOpen = false" x-show="giveOpen" x-transition.opacity></div>
    <div x-show="giveOpen" x-transition:enter="transition duration-200 ease-out" x-transition:enter-start="translate-y-4 scale-95 opacity-0"
        x-transition:enter-end="translate-y-0 scale-100 opacity-100"
        class="relative max-h-[92vh] w-full max-w-md overflow-y-auto rounded-3xl bg-white p-7 shadow-2xl sm:p-9">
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

        <details class="mt-6 rounded-2xl border border-brand-900/10 bg-paper p-4" @if ($errors->hasAny(['amount', 'receipt', 'phone'])) open @endif>
            <summary class="cursor-pointer text-sm font-semibold text-brand-900">Already sent your gift? Tell us, so we can say thank you</summary>
            <form method="POST" action="{{ route('gift.store') }}" enctype="multipart/form-data" class="mt-4 space-y-4">
                @csrf
                <div class="hidden" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>
                <div>
                    <label for="gift_name" class="field-label">Your name <span class="font-normal text-brand-950/40">(optional)</span></label>
                    <input id="gift_name" name="name" type="text" maxlength="150" value="{{ old('name') }}" placeholder="Adebayo Johnson" title="Example: Adebayo Johnson. Leave empty to give anonymously." class="field-input">
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="gift_amount" class="field-label">Amount (&#8358;) <span class="font-normal text-brand-950/40">(optional)</span></label>
                        <input id="gift_amount" name="amount" type="number" inputmode="numeric" min="1" value="{{ old('amount') }}" placeholder="5000" title="Example: 5000" class="field-input">
                        @error('amount')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="gift_phone" class="field-label">WhatsApp <span class="font-normal text-brand-950/40">(optional)</span></label>
                        <input id="gift_phone" name="phone" type="tel" inputmode="tel" maxlength="30" value="{{ old('phone') }}" placeholder="0803 123 4567" title="Example: 0803 123 4567. Only used to thank you." class="field-input">
                        @error('phone')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                </div>
                <x-admin.image name="receipt" label="Receipt" hint="A screenshot or photo of the transfer is fine. It is resized automatically." />
                <button type="submit" class="btn btn-gold w-full">I have sent my gift</button>
            </form>
        </details>

        <p class="mt-6 border-t border-brand-900/10 pt-5 text-sm italic leading-relaxed text-brand-950/65">
            &ldquo;Each one must give as he has decided in his heart&hellip; for God loves a cheerful giver.&rdquo; &mdash; 2 Corinthians 9:7
        </p>
    </div>
</div>
