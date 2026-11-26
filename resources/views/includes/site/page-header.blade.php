{{-- @include('includes.site.page-header', ['title' => '...', 'eyebrow' => '...', 'lead' => '...']) --}}
<section class="relative isolate overflow-hidden bg-brand-950 pb-16 pt-36 text-white sm:pb-20 sm:pt-40">
    <div class="absolute inset-0 -z-10 bg-gradient-to-br from-brand-900 via-brand-800 to-brand-950"></div>
    <div class="absolute -right-24 -top-24 -z-10 h-96 w-96 rounded-full bg-gold-400/15 blur-3xl"></div>
    <div class="absolute -bottom-32 left-1/4 -z-10 h-80 w-80 rounded-full bg-brand-500/30 blur-3xl"></div>
    <div class="container-x">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-sm text-white/60">
            <a href="{{ route('welcome') }}" class="hover:text-white">Home</a>
            <span aria-hidden="true">/</span>
            <span class="text-white">{{ $title }}</span>
        </nav>
        @if (! empty($eyebrow))
            <span class="eyebrow eyebrow-light mt-7">{{ $eyebrow }}</span>
        @endif
        <h1 class="mt-4 max-w-3xl text-4xl font-semibold leading-[1.08] tracking-tight sm:text-5xl lg:text-6xl">{{ $title }}</h1>
        @if (! empty($lead))
            <p class="mt-5 max-w-2xl text-lg leading-relaxed text-white/75">{{ $lead }}</p>
        @endif
    </div>
</section>
