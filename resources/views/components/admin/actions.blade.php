@props(['edit' => null, 'delete' => null, 'show' => null, 'message' => 'This record will be permanently removed.'])
<div class="flex items-center justify-end gap-1.5">
    {{ $slot }}
    @if ($show)
        <a href="{{ $show }}" class="grid h-9 w-9 place-items-center rounded-full text-brand-700 hover:bg-brand-50" title="View" aria-label="View"><x-icon name="eye" class="h-4 w-4" /></a>
    @endif
    @if ($edit)
        <a href="{{ $edit }}" class="grid h-9 w-9 place-items-center rounded-full text-brand-700 hover:bg-brand-50" title="Edit" aria-label="Edit"><x-icon name="pencil" class="h-4 w-4" /></a>
    @endif
    @if ($delete)
        <form method="POST" action="{{ $delete }}">
            @csrf
            @method('DELETE')
            <button type="button" title="Delete" aria-label="Delete" class="grid h-9 w-9 place-items-center rounded-full text-cross-600 hover:bg-cross-500/10"
                @click="$dispatch('confirm', { title: 'Delete this record?', message: @js($message), action: 'Delete', form: $el.closest('form') })"><x-icon name="trash" class="h-4 w-4" /></button>
        </form>
    @endif
</div>
