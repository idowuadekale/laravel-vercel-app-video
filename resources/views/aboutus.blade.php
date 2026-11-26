@extends('layouts.site')
@section('title', 'About Us | LASU C&S Chapter')
@section('description', 'The story, mission, vision and beliefs of the Lagos State University Cherubim & Seraphim Church Unification Campus Fellowship, founded in 1987.')
@section('solid-header', '1')

@section('content')
    @php
        $years = date('Y') - 1987;
        $timeline = [
            ['1987', 'LASU C&S was founded as a non-denominational Christian fellowship committed to worship, fellowship, and the teaching of God’s Word.'],
            ['1990s', 'The fellowship became firmly established on campus, with regular prayer meetings, Bible studies, and Christian fellowship among students.'],
            ['2000s', 'LASU C&S strengthened its focus on discipleship, evangelism, and leadership development, raising spiritually mature and responsible Christian leaders.'],
            ['2010s', 'The fellowship expanded its impact through structured leadership, outreach programs, and sustained spiritual activities within the university community.'],
            ['Till date ('.date('Y').')', 'Today, LASU C&S stands as a vibrant fellowship with decades of consistent worship, teaching, and service, continuing its mission of raising Christ-centered ambassadors.'],
        ];
    @endphp
    @include('includes.site.page-header', ['title' => 'About us', 'eyebrow' => 'Our story', 'lead' => 'A vibrant Christian fellowship raising godly men and women since 1987.'])

    {{-- Story + timeline --}}
    <section class="py-20 lg:py-28">
        <div class="container-x grid gap-16 lg:grid-cols-2">
            <div class="reveal">
                <span class="eyebrow">Welcome to church</span>
                <h2 class="section-title mt-4">{{ $years }} years of worship, discipleship and service</h2>
                <p class="mt-6 text-lg leading-relaxed text-brand-950/75">Cherubim and Seraphim Church Unification Campus Fellowship, Lagos State University Chapter, citizen of heaven (LASU C&S) is a vibrant Christian fellowship committed to raising godly men and women who live out the values of Christ both within and beyond the university community.</p>
                <p class="mt-5 text-lg leading-relaxed text-brand-950/75">Founded in 1987, LASU C&S has remained steadfast in its mandate for <strong>{{ $years }} years</strong> of continuous spiritual growth, worship, discipleship, and service (1987&ndash;{{ date('Y') }}). What began as a small gathering of believers has grown into a strong spiritual family dedicated to transforming lives through the Word of God, prayer, and practical Christian living.</p>
                <img src="{{ cld('hero/hero3', 900) }}" alt="LASU campus" loading="lazy" decoding="async" class="mt-10 aspect-[16/10] w-full rounded-3xl object-cover shadow-xl shadow-brand-900/10">
            </div>

            <ol class="reveal relative space-y-8 border-l-2 border-gold-400/60 pl-8" data-delay="1">
                @foreach ($timeline as [$when, $text])
                    <li class="relative">
                        <span class="absolute -left-[2.6rem] top-1 grid h-5 w-5 place-items-center rounded-full bg-gold-400 ring-4 ring-paper"></span>
                        <h3 class="font-display text-2xl font-semibold text-brand-900">{{ $when }}</h3>
                        <p class="mt-2 leading-relaxed text-brand-950/70">{{ $text }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- Mission & vision --}}
    <section class="relative overflow-hidden bg-brand-950 py-20 text-white lg:py-28">
        <div class="absolute -right-24 top-0 h-96 w-96 rounded-full bg-brand-600/30 blur-3xl"></div>
        <div class="container-x relative grid gap-6 lg:grid-cols-2">
            <div class="reveal glass rounded-3xl p-8 sm:p-10">
                <span class="grid h-12 w-12 place-items-center rounded-2xl bg-gold-400 text-brand-950"><x-icon name="globe" class="h-6 w-6" /></span>
                <h2 class="mt-6 text-3xl font-semibold">Our mission</h2>
                <p class="mt-4 text-lg leading-relaxed text-white/80">The mission statement of the Church shall be: To raise and nurture generations of Cherubim & Seraphim youths, especially students and graduates of higher institutions of learning in Nigeria and overseas, to worship together in oneness of mind and purpose, spread the gospel of Jesus Christ, teach the fear of God, love of God and mankind, with the view of making them Christ-like.</p>
            </div>
            <div class="reveal glass rounded-3xl p-8 sm:p-10" data-delay="1">
                <span class="grid h-12 w-12 place-items-center rounded-2xl bg-gold-400 text-brand-950"><x-icon name="book" class="h-6 w-6" /></span>
                <h2 class="mt-6 text-3xl font-semibold">Our vision</h2>
                <p class="mt-4 text-lg leading-relaxed text-white/80">The vision statement of the Church shall be &ldquo;That they all may be one, as You, Father, are in Me, and I in You&hellip;&rdquo; <span class="whitespace-nowrap font-semibold text-gold-300">(John 17:21)</span></p>
            </div>
        </div>
    </section>

    {{-- Banner image --}}
    <section class="container-x -mt-1 py-16">
        <img src="{{ cld('gallery/jesus', 1200) }}" alt="" loading="lazy" decoding="async" class="reveal mx-auto max-h-[28rem] w-full rounded-[2rem] object-cover shadow-xl shadow-brand-900/10">
    </section>

    {{-- Covenant song --}}
    <section class="pb-20 lg:pb-28">
        <div class="container-x max-w-4xl">
            <div class="reveal rounded-[2rem] bg-white p-8 text-center shadow-sm ring-1 ring-brand-900/5 sm:p-12">
                <span class="eyebrow justify-center">Our covenant song</span>
                <h2 class="section-title mt-4">C&S Hymn No. 803, Stanza 3</h2>
                <div class="mt-10 grid gap-8 text-left sm:grid-cols-2">
                    <pre class="whitespace-pre-wrap font-display text-lg leading-loose text-brand-950/80">Jo maje ki fitila egbe yi ku
jo mase je k' ota le ri gbe se
jo tun gbogbo ibaje inu re se
je ko gbile nu' fe oun' wa mimo
Wo Oba Sion o d' owo re
Nitori Jesu ma sai gbo ebe wa</pre>
                    <pre class="whitespace-pre-wrap font-display text-lg leading-loose text-brand-950/80">Quench not thy light forever in this order
Never allow the foes to draw us back
Remove the filthiness in every corner
Establish us forever and ever more
Thou God of Zion, oh! God of light
Let not the savour of Thy salt ever lost</pre>
                </div>
            </div>
        </div>
    </section>

    {{-- Beliefs --}}
    <section class="bg-white py-20 lg:py-28">
        <div class="container-x max-w-4xl">
            <div class="reveal">
                <span class="eyebrow">What we believe</span>
                <h2 class="section-title mt-4">The Trinity Of The Father, The Son And The Holy Spirit In The God Head:</h2>
                <blockquote class="mt-8 whitespace-pre-line border-l-4 border-gold-400 pl-6 text-lg leading-relaxed text-brand-950/75">“We believe in the supremacy and sovereignty of God the
father. We recognize and accept that he created the heaven,
earth, and everything for his purpose (Deut. 6:4)
We believe that Jesus Christ is the only begotten son of God
who came into this world with humility and died for our sin;
through His death and resurrection, He gave us Salvation (1
Cor. 15:16-17). We believe that Christ is the word and life
from God (John 1) and in His second coming (1 Thess. 4:16-
17).
It is also our belief that the Holy Spirit is the third Trinity who
evolves from the father and the Son to comfort, direct and
empower man (John 14). We recognize and accept the
manifestation of Holy Spirit through the gifts of Hoy Spirit
such as wisdom, faith, healing, the working of miracles,
6 prophecy, discerning of spirit, diverse kinds of tongues and
interpretation of tongue etc. (1 Cor. 12:8-11), and also the
fruits of the Holy Spirit as Love, Joy, Peace, gentleness,
Longsuffering, goodness, faith, meekness and temperance:
(Gal 5:22-23).”</blockquote>
            </div>
        </div>
    </section>
@endsection
