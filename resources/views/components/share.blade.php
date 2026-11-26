@props(['title', 'text' => '', 'url', 'kind' => 'icon'])
<div x-data="shareMenu(@js(['title' => $title, 'text' => $text, 'url' => $url]))" class="relative" @click.outside="open = false" @keydown.escape.window="open = false">
    <button type="button" @click="go()" title="Share" aria-label="Share {{ $title }}"
        @class(['btn btn-outline' => $kind === 'button', 'grid h-10 w-10 place-items-center rounded-full border border-brand-900/15 text-brand-900 transition hover:bg-brand-900 hover:text-white' => $kind !== 'button'])>
        <x-icon name="share" class="h-4 w-4" x-show="!done" /><x-icon name="check" class="h-4 w-4" x-show="done" x-cloak />
        @if ($kind === 'button')<span x-text="done ? 'Link copied' : 'Share'">Share</span>@endif
    </button>
    <div x-show="open" x-cloak x-transition class="absolute bottom-full right-0 z-30 mb-2 w-52 rounded-2xl bg-white p-2 text-sm font-medium text-brand-950 shadow-xl ring-1 ring-brand-900/10">
        <a :href="wa" target="_blank" rel="noopener" class="block rounded-xl px-3 py-2.5 hover:bg-brand-50">WhatsApp</a>
        <a :href="fb" target="_blank" rel="noopener" class="block rounded-xl px-3 py-2.5 hover:bg-brand-50">Facebook</a>
        <a :href="tw" target="_blank" rel="noopener" class="block rounded-xl px-3 py-2.5 hover:bg-brand-50">X (Twitter)</a>
        <a :href="tg" target="_blank" rel="noopener" class="block rounded-xl px-3 py-2.5 hover:bg-brand-50">Telegram</a>
        <button type="button" @click="copy()" class="block w-full rounded-xl px-3 py-2.5 text-left hover:bg-brand-50">Copy link</button>
    </div>
</div>
