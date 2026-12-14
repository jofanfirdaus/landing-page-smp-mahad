@extends('layouts.app')
@section('title', 'Beranda')

@php
    $statItems = [
        ['👨‍🏫', 'Guru', $stats['guru']],
        ['🧑‍💼', 'Karyawan', $stats['karyawan']],
        ['🎓', 'Siswa', $school->student_count],
    ];
@endphp

@section('content')

    {{-- 1. Slideshow --}}
    @if ($slides->isNotEmpty())
        <section id="hero-slider" class="relative h-[420px] overflow-hidden rounded-3xl bg-brand-900 sm:h-[540px]">
            @foreach ($slides as $slide)
                <div data-slide
                     class="absolute inset-0 transition-opacity duration-700 {{ $loop->first ? 'z-10 opacity-100' : 'pointer-events-none opacity-0' }}">
                    @if ($slide->is_video)
                        <video src="{{ $slide->url }}" muted playsinline preload="metadata"
                               @if ($slides->count() === 1) loop @endif
                               class="h-full w-full object-cover"></video>
                    @else
                        <img src="{{ $slide->url }}" alt="{{ $slide->title ?? 'Slide' }}" class="h-full w-full object-cover">
                    @endif

                    @if ($slide->title || $slide->subtitle || $slide->button_label)
                        <div class="absolute inset-0 bg-gradient-to-r from-brand-950/80 via-brand-900/40 to-transparent"></div>

                        <div class="absolute inset-0 flex items-center">
                            <div class="max-w-2xl px-8 text-white sm:px-14">
                                <span class="block h-1.5 w-16 rounded-full bg-accent-500"></span>
                                @if ($slide->title)
                                    <h2 class="mt-4 text-3xl font-extrabold leading-tight sm:text-5xl">{{ $slide->title }}</h2>
                                @endif
                                @if ($slide->subtitle)
                                    <p class="mt-3 text-base text-brand-50 sm:text-lg">{{ $slide->subtitle }}</p>
                                @endif
                                @if ($slide->button_label && $slide->button_url)
                                    <a href="{{ $slide->button_url }}"
                                       class="mt-6 inline-block rounded-full bg-accent-500 px-7 py-3 font-bold text-brand-950 shadow transition hover:bg-accent-400">
                                        {{ $slide->button_label }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach

            @if ($slides->count() > 1)
                <button type="button" id="slide-prev" aria-label="Sebelumnya"
                        class="absolute left-3 top-1/2 z-20 hidden h-11 w-11 -translate-y-1/2 rounded-full bg-black/30 text-2xl text-white transition hover:bg-accent-500 hover:text-brand-950 sm:block">‹</button>
                <button type="button" id="slide-next" aria-label="Berikutnya"
                        class="absolute right-3 top-1/2 z-20 hidden h-11 w-11 -translate-y-1/2 rounded-full bg-black/30 text-2xl text-white transition hover:bg-accent-500 hover:text-brand-950 sm:block">›</button>

                <div class="absolute bottom-4 left-1/2 z-20 flex -translate-x-1/2 gap-2">
                    @foreach ($slides as $slide)
                        <button type="button" data-dot aria-label="Slide {{ $loop->iteration }}"
                                class="h-2.5 rounded-full transition-all {{ $loop->first ? 'w-8 bg-accent-500' : 'w-2.5 bg-white/60' }}"></button>
                    @endforeach
                </div>
            @endif
        </section>
    @else
        <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-brand-800 to-brand-500 px-8 py-20 text-white sm:px-14">
            <div class="absolute -bottom-20 -right-10 h-64 w-64 rounded-full bg-accent-400/30 blur-2xl"></div>
            <span class="block h-1.5 w-16 rounded-full bg-accent-500"></span>
            <h1 class="mt-4 text-4xl font-extrabold sm:text-5xl">SMP Ma'had Islam Semarang</h1>
            <p class="mt-3 text-brand-100">Tambahkan slide lewat panel admin: menu Slides.</p>
        </section>
    @endif

    {{-- 2. Jumlah guru, karyawan, siswa --}}
    <section class="relative z-10 mx-4 -mt-8 grid grid-cols-3 divide-x divide-gray-100 rounded-2xl bg-white p-5 shadow-lg shadow-brand-900/10 ring-1 ring-gray-100 sm:mx-10 sm:p-6">
        @foreach ($statItems as [$icon, $label, $value])
            <div class="text-center">
                <div class="text-2xl sm:text-3xl">{{ $icon }}</div>
                <p data-count="{{ $value }}" class="mt-1 text-2xl font-extrabold text-brand-600 sm:text-4xl">
                    {{ number_format($value, 0, ',', '.') }}
                </p>
                <p class="mt-0.5 text-xs font-semibold text-gray-500 sm:text-sm">{{ $label }}</p>
                <span class="mx-auto mt-2 block h-1 w-8 rounded-full bg-accent-500"></span>
            </div>
        @endforeach
    </section>

        {{-- 3. Sambutan kepala sekolah --}}
    @if ($school->principal_greeting || $school->principal_name)
        <section class="mt-16">
            <div class="grid items-start gap-8 md:grid-cols-[260px_1fr] md:gap-12">

                {{-- Foto + nama --}}
                <div class="mx-auto w-48 sm:w-56 md:sticky md:top-28 md:w-full">
                    <div class="relative">
                        <div class="absolute -bottom-3 -right-3 h-full w-full rounded-3xl bg-accent-400"></div>
                        <div class="relative aspect-[4/5] overflow-hidden rounded-3xl bg-brand-100 shadow-lg">
                            @if ($school->principal_photo)
                                <img src="{{ asset('storage/'.$school->principal_photo) }}"
                                     alt="{{ $school->principal_name ?? 'Kepala Sekolah' }}"
                                     class="h-full w-full object-cover object-top">
                            @else
                                <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-brand-100 to-brand-200 text-7xl font-extrabold text-brand-500">
                                    {{ \Illuminate\Support\Str::of($school->principal_name ?? 'K')->substr(0, 1)->upper() }}
                                </div>
                            @endif
                        </div>
                    </div>

                    @if ($school->principal_name)
                        <div class="mt-6 text-center">
                            <p class="font-bold leading-snug text-gray-900">{{ $school->principal_name }}</p>
                            <p class="mt-0.5 text-sm text-gray-500">Kepala SMP Ma'had Islam Semarang</p>
                        </div>
                    @endif
                </div>

                {{-- Teks sambutan --}}
                <div>
                    <p class="text-sm font-bold uppercase tracking-widest text-brand-600">Sambutan</p>
                    <h2 class="mt-1 text-3xl font-extrabold text-gray-900">Kepala Sekolah</h2>
                    <span class="mt-3 block h-1 w-16 rounded-full bg-accent-500"></span>

                    @if ($school->principal_greeting)
                        <div class="mt-6 border-l-4 border-accent-500 pl-5">
                            <div class="relative">
                                <div id="greeting" class="prose-content max-h-64 overflow-hidden">
                                    {!! $school->principal_greeting !!}
                                </div>
                                <div id="greeting-fade"
                                     class="pointer-events-none absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-gray-50 to-transparent"></div>
                            </div>
                            <button type="button" id="greeting-toggle"
                                    class="mt-3 text-sm font-bold text-brand-700 hover:underline">
                                Baca selengkapnya ↓
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </section>
    @endif
       {{-- 4. Berita terbaru --}}
    <section class="mt-16">
        <div class="mb-8 flex items-end justify-between gap-4">
            <div>
                <p class="text-sm font-bold uppercase tracking-widest text-brand-600">Kabar Sekolah</p>
                <h2 class="mt-1 text-3xl font-extrabold text-gray-900">Berita Terbaru</h2>
                <span class="mt-3 block h-1 w-16 rounded-full bg-accent-500"></span>
            </div>
            <a href="{{ route('posts.index') }}" class="shrink-0 text-sm font-semibold text-brand-700 hover:underline">Lihat semua →</a>
        </div>

        @if ($posts->isEmpty())
            <p class="rounded-2xl bg-white p-8 text-center text-gray-500 ring-1 ring-gray-100">Belum ada berita.</p>
        @else
            @php
                $featured = $posts->first();
                $others = $posts->skip(1);
            @endphp

            <div class="grid gap-6 {{ $others->isNotEmpty() ? 'lg:grid-cols-5' : '' }}">

                {{-- Berita utama --}}
                <a href="{{ route('posts.show', $featured) }}"
                   class="group relative block min-h-[320px] overflow-hidden rounded-3xl bg-brand-900 shadow-sm {{ $others->isNotEmpty() ? 'lg:col-span-3' : 'min-h-[380px]' }}">
                    @if ($featured->cover)
                        <img src="{{ asset('storage/'.$featured->cover) }}" alt="{{ $featured->title }}"
                             class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-105">
                    @else
                        <div class="absolute inset-0 bg-gradient-to-br from-brand-700 to-brand-500"></div>
                    @endif

                    <div class="absolute inset-0 bg-gradient-to-t from-brand-950/95 via-brand-950/40 to-transparent"></div>

                    <div class="absolute inset-x-0 bottom-0 p-6 text-white sm:p-8">
                        <span class="inline-block rounded-full bg-accent-500 px-3 py-1 text-xs font-bold text-brand-950">
                            {{ $featured->published_at->translatedFormat('d F Y') }}
                        </span>
                        <h3 class="mt-3 line-clamp-3 text-2xl font-extrabold leading-tight sm:text-3xl">{{ $featured->title }}</h3>
                        <p class="mt-2 line-clamp-2 text-sm text-brand-50 sm:text-base">
                            {{ $featured->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($featured->content), 160) }}
                        </p>
                        <span class="mt-4 inline-block text-sm font-bold text-accent-300 group-hover:underline">Baca selengkapnya →</span>
                    </div>
                </a>

                {{-- Berita lainnya --}}
                @if ($others->isNotEmpty())
                    <div class="flex flex-col gap-4 lg:col-span-2">
                        @foreach ($others as $post)
                            <a href="{{ route('posts.show', $post) }}"
                               class="group flex flex-1 gap-4 rounded-2xl bg-white p-3 shadow-sm ring-1 ring-gray-100 transition hover:-translate-y-0.5 hover:shadow-md">
                                <div class="h-24 w-28 shrink-0 overflow-hidden rounded-xl bg-gradient-to-br from-brand-100 to-brand-200 sm:h-28 sm:w-36">
                                    @if ($post->cover)
                                        <img src="{{ asset('storage/'.$post->cover) }}" alt="{{ $post->title }}"
                                             class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                                    @endif
                                </div>
                                <div class="flex min-w-0 flex-col justify-center">
                                    <p class="text-xs font-semibold text-brand-600">{{ $post->published_at->translatedFormat('d F Y') }}</p>
                                    <h3 class="mt-1 line-clamp-3 font-bold leading-snug text-gray-900 group-hover:text-brand-700">{{ $post->title }}</h3>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif
    </section>

        {{-- 5. Galeri --}}
    <section class="mt-16">
        <div class="mb-8 flex items-end justify-between gap-4">
            <div>
                <p class="text-sm font-bold uppercase tracking-widest text-brand-600">Dokumentasi</p>
                <h2 class="mt-1 text-3xl font-extrabold text-gray-900">Galeri Kegiatan</h2>
                <span class="mt-3 block h-1 w-16 rounded-full bg-accent-500"></span>
            </div>
            <a href="{{ route('albums.index') }}" class="shrink-0 text-sm font-semibold text-brand-700 hover:underline">Lihat semua →</a>
        </div>

        @if ($albums->isEmpty())
            <p class="rounded-2xl bg-white p-8 text-center text-gray-500 ring-1 ring-gray-100">Belum ada album.</p>

        @elseif ($albums->count() >= 5)
            {{-- Mosaik: 1 album besar + 4 album kecil --}}
            <div class="grid auto-rows-[170px] grid-cols-2 gap-3 sm:auto-rows-[220px] sm:gap-4 lg:grid-cols-4">
                @foreach ($albums->take(5) as $album)
                    <a href="{{ route('albums.show', $album) }}"
                       class="group relative block overflow-hidden rounded-2xl bg-brand-900 {{ $loop->first ? 'col-span-2 row-span-2' : '' }}">
                        @if ($album->cover)
                            <img src="{{ asset('storage/'.$album->cover) }}" alt="{{ $album->title }}"
                                 class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-110">
                        @else
                            <div class="absolute inset-0 bg-gradient-to-br from-brand-700 to-brand-500"></div>
                        @endif

                        <div class="absolute inset-0 bg-gradient-to-t from-brand-950/90 via-brand-950/20 to-transparent"></div>

                        <span class="absolute right-3 top-3 rounded-full bg-black/50 px-2.5 py-1 text-xs font-medium text-white">
                            {{ count($album->photos ?? []) }} foto
                        </span>

                        <div class="absolute inset-x-0 bottom-0 p-4 text-white {{ $loop->first ? 'sm:p-6' : '' }}">
                            @if ($album->event_date)
                                <p class="text-xs font-semibold text-accent-300">{{ $album->event_date->translatedFormat('d F Y') }}</p>
                            @endif
                            <h3 class="mt-0.5 line-clamp-2 font-bold leading-snug {{ $loop->first ? 'text-xl sm:text-3xl' : 'text-sm sm:text-base' }}">
                                {{ $album->title }}
                            </h3>
                        </div>
                    </a>
                @endforeach
            </div>

        @else
            {{-- Kurang dari 5 album: tampil sebagai kartu biasa --}}
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($albums as $album)
                    <x-album-card :album="$album" />
                @endforeach
            </div>
        @endif
    </section>

        {{-- 6. Kontak --}}
    @php
        $socials = array_filter([
            'Instagram' => $school->instagram_url,
            'YouTube' => $school->youtube_url,
            'Facebook' => $school->facebook_url,
        ]);

        $contactItems = [
            ['📍', 'Alamat', $school->address, $school->directions_url],
            ['📞', 'Telepon', $school->phone, $school->phone_href],
            ['✉️', 'Email', $school->email, $school->email ? 'mailto:'.$school->email : null],
        ];
    @endphp

    <section id="kontak" class="mt-16 scroll-mt-24">
        <div class="text-center">
            <p class="text-sm font-bold uppercase tracking-widest text-brand-600">Kontak</p>
            <h2 class="mt-1 text-3xl font-extrabold text-gray-900">Hubungi Kami</h2>
            <span class="mx-auto mt-3 block h-1 w-16 rounded-full bg-accent-500"></span>
        </div>

        <div class="mt-10 grid gap-6 lg:grid-cols-2">

            {{-- Info kontak --}}
            <div class="space-y-4">
                @foreach ($contactItems as [$icon, $label, $value, $href])
                    @if ($value)
                        <div class="flex items-start gap-4 rounded-2xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-accent-100 text-xl">{{ $icon }}</div>
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-brand-700">{{ $label }}</p>
                                @if ($href)
                                    <a href="{{ $href }}"
                                       @if ($label === 'Alamat') target="_blank" rel="noopener" @endif
                                       class="break-words text-gray-700 hover:text-brand-700 hover:underline">{{ $value }}</a>
                                @else
                                    <p class="break-words text-gray-700">{{ $value }}</p>
                                @endif
                            </div>
                        </div>
                    @endif
                @endforeach

                @if ($school->whatsapp_url || $socials)
                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        @if ($school->whatsapp_url)
                            <a href="{{ $school->whatsapp_url }}" target="_blank" rel="noopener"
                               class="rounded-full bg-accent-500 px-7 py-3 font-bold text-brand-950 shadow transition hover:bg-accent-400">
                                💬 Chat via WhatsApp
                            </a>
                        @endif

                        @foreach ($socials as $name => $url)
                            <a href="{{ $url }}" target="_blank" rel="noopener"
                               class="rounded-full border border-brand-200 bg-white px-5 py-3 text-sm font-semibold text-brand-700 transition hover:border-brand-500 hover:bg-brand-50">
                                {{ $name }}
                            </a>
                        @endforeach
                    </div>
                @endif

                @unless ($school->address || $school->phone || $school->email)
                    <p class="rounded-2xl bg-white p-6 text-gray-500 ring-1 ring-gray-100">
                        Data kontak belum diisi. Isi di panel admin: menu School Settings.
                    </p>
                @endunless
            </div>

            {{-- Peta --}}
            <div class="min-h-[320px] overflow-hidden rounded-2xl bg-brand-50 shadow-sm ring-1 ring-gray-100">
                @if ($school->maps_src)
                    <iframe src="{{ $school->maps_src }}" title="Lokasi SMP Ma'had Islam Semarang" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            class="h-full min-h-[320px] w-full border-0"></iframe>
                @else
                    <div class="flex h-full min-h-[320px] flex-col items-center justify-center gap-3 p-6 text-center text-sm text-gray-500">
                        <span class="text-4xl">🗺️</span>
                        <p>Peta belum diatur.</p>
                        @if ($school->directions_url)
                            <a href="{{ $school->directions_url }}" target="_blank" rel="noopener"
                               class="rounded-full bg-brand-600 px-5 py-2 font-semibold text-white hover:bg-brand-700">Buka di Google Maps</a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Animasi angka naik --}}
    <script>
        (function () {
            const fmt = new Intl.NumberFormat('id-ID');
            const els = document.querySelectorAll('[data-count]');

            if (! ('IntersectionObserver' in window)) return;

            const observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (! entry.isIntersecting) return;
                    observer.unobserve(entry.target);

                    const el = entry.target;
                    const target = parseInt(el.dataset.count, 10) || 0;
                    const start = performance.now();
                    const duration = 1200;

                    function tick(now) {
                        const p = Math.min((now - start) / duration, 1);
                        const eased = 1 - Math.pow(1 - p, 3);
                        el.textContent = fmt.format(Math.round(target * eased));
                        if (p < 1) requestAnimationFrame(tick);
                    }

                    requestAnimationFrame(tick);
                });
            }, { threshold: 0.4 });

            els.forEach(function (el) { observer.observe(el); });
        })();
    </script>

        {{-- Tombol "Baca selengkapnya" sambutan --}}
    <script>
        (function () {
            const box = document.getElementById('greeting');
            const fade = document.getElementById('greeting-fade');
            const btn = document.getElementById('greeting-toggle');
            if (! box || ! btn) return;

            // Teks pendek tidak terpotong, jadi tombol dan efek pudar disembunyikan.
            if (box.scrollHeight <= box.clientHeight + 4) {
                btn.classList.add('hidden');
                fade.classList.add('hidden');
                return;
            }

            btn.addEventListener('click', function () {
                const collapsed = box.classList.toggle('max-h-64');
                fade.classList.toggle('hidden', ! collapsed);
                btn.textContent = collapsed ? 'Baca selengkapnya ↓' : 'Tutup ↑';
            });
        })();
    </script>

    @if ($slides->count() > 0)
        <script>
            (function () {
                const root = document.getElementById('hero-slider');
                const slides = Array.from(root.querySelectorAll('[data-slide]'));
                const dots = Array.from(root.querySelectorAll('[data-dot]'));
                let current = 0;
                let timer = null;

                function schedule() {
                    clearTimeout(timer);
                    if (slides.length < 2) return;
                    const hasVideo = slides[current].querySelector('video');
                    timer = setTimeout(next, hasVideo ? 30000 : 6000);
                }

                function show(i) {
                    current = (i + slides.length) % slides.length;

                    slides.forEach(function (slide, idx) {
                        const active = idx === current;
                        slide.classList.toggle('opacity-100', active);
                        slide.classList.toggle('z-10', active);
                        slide.classList.toggle('opacity-0', !active);
                        slide.classList.toggle('pointer-events-none', !active);

                        const video = slide.querySelector('video');
                        if (video) {
                            if (active) { video.currentTime = 0; video.play().catch(function () {}); }
                            else { video.pause(); }
                        }
                    });

                    dots.forEach(function (dot, idx) {
                        const active = idx === current;
                        dot.classList.toggle('w-8', active);
                        dot.classList.toggle('bg-accent-500', active);
                        dot.classList.toggle('w-2.5', !active);
                        dot.classList.toggle('bg-white/60', !active);
                    });

                    schedule();
                }

                function next() { show(current + 1); }

                slides.forEach(function (slide, idx) {
                    const video = slide.querySelector('video');
                    if (video && slides.length > 1) {
                        video.addEventListener('ended', function () { if (idx === current) next(); });
                    }
                });

                dots.forEach(function (dot, idx) { dot.addEventListener('click', function () { show(idx); }); });

                const prev = document.getElementById('slide-prev');
                const nxt = document.getElementById('slide-next');
                if (prev) prev.addEventListener('click', function () { show(current - 1); });
                if (nxt) nxt.addEventListener('click', next);

                root.addEventListener('mouseenter', function () { clearTimeout(timer); });
                root.addEventListener('mouseleave', schedule);

                show(0);
            })();
        </script>
    @endif
@endsection