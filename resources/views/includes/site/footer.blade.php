<footer class="bg-brand-950 text-white/75">
    <div class="container-x grid gap-12 py-16 md:grid-cols-2 lg:grid-cols-12">
        <div class="lg:col-span-5">
            <div class="flex items-center gap-3">
                <span class="rounded-2xl bg-white p-1"><img src="{{ cld('logo/lasu_cns_logo', 240) }}" alt="" class="h-11 w-auto" width="66" height="44" loading="lazy"></span>
            </div>
            <p class="mt-6 max-w-sm font-display text-xl leading-snug text-white">Cherubim &amp; Seraphim Church Unification Campus Fellowship, Lagos State University Chapter.</p>
            <p class="mt-3 text-sm text-white/60">Citizen of heaven.</p>
            <div class="mt-6 flex flex-wrap gap-2.5">
                @include('includes.site.socials')
            </div>
            <button type="button" data-install class="btn btn-gold btn-sm mt-6 hidden"><x-icon name="download" class="h-3.5 w-3.5" /> Install the app</button>
        </div>

        <div class="lg:col-span-3">
            <h4 class="font-sans text-xs font-semibold uppercase tracking-[0.2em] text-gold-300">Explore</h4>
            <ul class="mt-5 space-y-3 text-sm">
                <li><a href="{{ route('aboutus') }}" class="transition hover:text-white">About us</a></li>
                <li><a href="{{ route('programs.index') }}" class="transition hover:text-white">Programs</a></li>
                <li><a href="{{ route('announcements.index') }}" class="transition hover:text-white">Announcements</a></li>
                <li><a href="{{ route('executives.index') }}" class="transition hover:text-white">Executives</a></li>
                <li><a href="{{ route('leaders.index') }}" class="transition hover:text-white">Past &amp; present leaders</a></li>
                <li><a href="{{ route('birthdays.index') }}" class="transition hover:text-white">Birthdays</a></li>
                <li><a href="{{ route('galleries.index') }}" class="transition hover:text-white">Gallery</a></li>
            </ul>
        </div>

        <div class="lg:col-span-4">
            <h4 class="font-sans text-xs font-semibold uppercase tracking-[0.2em] text-gold-300">Reach us</h4>
            <ul class="mt-5 space-y-4 text-sm">
                @if ($landing?->address)
                    <li class="flex gap-3"><x-icon name="map-pin" class="mt-0.5 h-5 w-5 shrink-0 text-gold-300" /><span>{{ $landing->address }}</span></li>
                @endif
                @if ($landing?->phone)
                    <li class="flex gap-3"><x-icon name="phone" class="mt-0.5 h-5 w-5 shrink-0 text-gold-300" /><a href="tel:{{ preg_replace('/\s+/', '', $landing->phone) }}" class="hover:text-white">{{ $landing->phone }}</a></li>
                @endif
                @if ($landing?->email)
                    <li class="flex gap-3"><x-icon name="mail" class="mt-0.5 h-5 w-5 shrink-0 text-gold-300" /><a href="mailto:{{ $landing->email }}" class="break-all hover:text-white">{{ $landing->email }}</a></li>
                @endif
                <li><a href="{{ route('contact') }}" class="inline-flex items-center gap-2 font-semibold text-white hover:text-gold-300">Send us a message <x-icon name="arrow-right" class="h-4 w-4" /></a></li>
            </ul>
        </div>
    </div>
    <div class="border-t border-white/10">
        <div class="container-x flex flex-col items-center justify-between gap-3 py-6 text-xs text-white/50 sm:flex-row">
            <p>&copy; {{ date('Y') }} LASU C&amp;S Chapter. All rights reserved.</p>
            <div class="flex flex-wrap items-center gap-x-6 gap-y-2">
                @if ($oldSiteUrl = \App\Models\Setting::value('old_site_url'))
                    <a href="{{ $oldSiteUrl }}" target="_blank" rel="noopener" class="hover:text-white">{{ \App\Models\Setting::value('old_site_label', 'Our previous website') }} &nearr;</a>
                @endif
                <a href="{{ route('dashboard') }}" class="hover:text-white">Admin login</a>
            </div>
        </div>
    </div>
</footer>
