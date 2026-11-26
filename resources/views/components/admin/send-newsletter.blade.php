@props(['template', 'total' => 0, 'delivered' => 0, 'kind' => 'icon'])
<div x-data="newsletterSender({ url: @js(route('templates.send', $template)), retryUrl: @js(route('templates.retry', $template)), total: {{ (int) $total }}, sent: {{ (int) $delivered }} })" class="inline-block">
    @if ($kind === 'icon')
        <button type="button" @click="open = true" title="Send to subscribers" aria-label="Send to subscribers" class="grid h-9 w-9 place-items-center rounded-full text-emerald-700 hover:bg-emerald-50"><x-icon name="send" class="h-4 w-4" /></button>
    @else
        <button type="button" @click="open = true" class="btn btn-gold btn-sm"><x-icon name="send" class="h-3.5 w-3.5" /> Send to subscribers</button>
    @endif

    <div x-show="open" x-cloak class="fixed inset-0 z-50 grid place-items-center p-4 text-left" role="dialog" aria-modal="true">
        <div class="absolute inset-0 bg-brand-950/60 backdrop-blur-sm" @click="close()"></div>
        <div class="relative w-full max-w-md rounded-3xl bg-white p-7 shadow-2xl">
            <span class="grid h-12 w-12 place-items-center rounded-2xl bg-emerald-50 text-emerald-700"><x-icon name="send" class="h-6 w-6" /></span>
            <h3 class="mt-5 font-display text-xl font-semibold">Send newsletter</h3>
            <p class="mt-1 truncate text-sm text-brand-950/55">{{ $template->subject }}</p>

            <div x-show="phase === 'confirm'">
                <template x-if="total === 0"><p class="mt-5 text-sm text-brand-950/70">There are no subscribers yet.</p></template>
                <template x-if="total > 0 && remaining === 0 && failed === 0"><p class="mt-5 text-sm text-brand-950/70">Every subscriber has already received this newsletter.</p></template>
                <template x-if="remaining > 0">
                    <p class="mt-5 text-sm leading-relaxed text-brand-950/70">
                        <span x-show="sent === 0">This emails all <strong x-text="total"></strong> subscribers now.</span>
                        <span x-show="sent > 0"><strong x-text="sent"></strong> of <strong x-text="total"></strong> already received it. Continue with the other <strong x-text="remaining"></strong>?</span>
                        Keep this window open until it finishes.
                    </p>
                </template>
                <div class="mt-7 flex justify-end gap-3">
                    <button type="button" class="btn btn-outline btn-sm" @click="close()">Cancel</button>
                    <button type="button" class="btn btn-gold btn-sm" x-show="remaining > 0" @click="start()">Send now</button>
                </div>
            </div>

            <div x-show="phase === 'sending' || phase === 'paused'" x-cloak>
                <div class="mt-6 h-3 overflow-hidden rounded-full bg-brand-50"><div class="h-full rounded-full bg-emerald-500 transition-all duration-300" :style="{ width: pct + '%' }"></div></div>
                <p class="mt-3 text-sm text-brand-950/70"><strong x-text="sent"></strong> sent<span x-show="failed > 0">, <strong class="text-cross-600" x-text="failed"></strong> failed</span> of <strong x-text="total"></strong> (<span x-text="pct"></span>%)</p>
                <p x-show="phase === 'sending'" class="mt-2 text-xs text-brand-950/50">Sending. Please keep this window open.</p>
                <p x-show="error" x-text="error" class="mt-3 text-sm text-cross-600"></p>
                <div class="mt-6 flex justify-end gap-3" x-show="phase === 'paused'">
                    <button type="button" class="btn btn-outline btn-sm" @click="close()">Close</button>
                    <button type="button" class="btn btn-gold btn-sm" @click="start()">Resume</button>
                </div>
            </div>

            <div x-show="phase === 'done'" x-cloak>
                <p class="mt-6 rounded-2xl bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">Done. Sent to <span x-text="sent"></span> of <span x-text="total"></span> subscribers.</p>
                <p x-show="failed > 0" class="mt-3 text-sm text-cross-600"><span x-text="failed"></span> could not be delivered (invalid address or mail server problem).</p>
                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" class="btn btn-outline btn-sm" x-show="failed > 0" @click="retry()">Retry failed</button>
                    <button type="button" class="btn btn-dark btn-sm" @click="close()">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>
