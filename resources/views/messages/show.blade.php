@php
    $digits = $message->whatsappDigits();
    $greeting = 'Hello '.$message->name.', this is LASU C&S Chapter. Thank you for your message about "'.$message->subject.'". ';
@endphp
<x-app-layout>
    <x-slot name="header">Message</x-slot>
    <x-slot name="actions"><a href="{{ route('messages.index') }}" class="btn btn-outline btn-sm"><x-icon name="arrow-left" class="h-3.5 w-3.5" /> Inbox</a></x-slot>

    <x-admin.card :title="$message->subject" :subtitle="'Received '.$message->created_at->timezone('Africa/Lagos')->format('l, j F Y \a\t g:i A').' ('.$message->created_at->diffForHumans().')'" class="mx-auto max-w-3xl">
        <dl class="grid gap-4 rounded-2xl bg-paper p-5 text-sm sm:grid-cols-3">
            <div><dt class="text-xs font-semibold uppercase tracking-wider text-brand-950/50">From</dt><dd class="mt-1 font-semibold">{{ $message->name }}</dd></div>
            <div><dt class="text-xs font-semibold uppercase tracking-wider text-brand-950/50">Email</dt><dd class="mt-1 break-all"><a href="mailto:{{ $message->email }}" class="font-medium text-brand-700 hover:underline">{{ $message->email }}</a></dd></div>
            <div><dt class="text-xs font-semibold uppercase tracking-wider text-brand-950/50">WhatsApp</dt><dd class="mt-1">@if ($digits)<a href="https://wa.me/{{ $digits }}?text={{ rawurlencode($greeting) }}" target="_blank" rel="noopener" class="font-medium text-emerald-700 hover:underline">{{ $message->phone }}</a>@else<span class="text-brand-950/40">Not given</span>@endif</dd></div>
        </dl>

        <p class="mt-6 whitespace-pre-line text-base leading-relaxed text-brand-950/85">{{ $message->message }}</p>

        <div class="mt-8 flex flex-wrap gap-3 border-t border-brand-900/10 pt-6">
            <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: '.$message->subject) }}" class="btn btn-dark btn-sm"><x-icon name="mail" class="h-3.5 w-3.5" /> Reply by email</a>
            @if ($digits)
                <a href="https://wa.me/{{ $digits }}?text={{ rawurlencode($greeting) }}" target="_blank" rel="noopener" class="btn btn-sm bg-emerald-600 text-white hover:bg-emerald-700"><x-icon name="chat" class="h-3.5 w-3.5" /> Chat on WhatsApp</a>
            @endif
            <form method="POST" action="{{ route('messages.replied', $message) }}">@csrf<button type="submit" class="btn btn-outline btn-sm"><x-icon name="check" class="h-3.5 w-3.5" /> {{ $message->replied_at ? 'Mark as not replied' : 'Mark as replied' }}</button></form>
            <form method="POST" action="{{ route('messages.destroy', $message) }}" class="ml-auto">@csrf @method('DELETE')
                <button type="button" class="btn btn-sm text-cross-600 hover:bg-cross-500/10" @click="$dispatch('confirm', { title: 'Delete this message?', message: 'It will be permanently removed.', action: 'Delete', form: $el.closest('form') })"><x-icon name="trash" class="h-3.5 w-3.5" /> Delete</button>
            </form>
        </div>
        @if ($message->replied_at)<p class="mt-4 text-xs text-emerald-700">Marked as replied {{ $message->replied_at->diffForHumans() }}.</p>@endif
    </x-admin.card>
</x-app-layout>
