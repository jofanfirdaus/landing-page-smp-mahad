@php
    $school = \App\Models\SchoolSetting::current();
    $profilePages = \App\Models\SchoolPage::published()->get();
    $hasLogo = file_exists(public_path('images/logo.png'));
    $link = fn (bool $active) => $active
        ? 'bg-brand-50 text-brand-700'
        : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900';
    $socials = array_filter([
        'Instagram' => $school->instagram_url,
        'YouTube' => $school->youtube_url,
        'Facebook' => $school->facebook_url,
    ]);
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SMP Ma\'had Islam Semarang') | SMP Ma'had Islam Semarang</title>
    @if ($hasLogo)
        <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-gray-50 font-sans text-gray-800 antialiased">

    {{-- Bar kontak --}}
    <div class="hidden bg-brand-900 text-xs text-brand-100 sm:block">
        <div class="mx-auto flex max-w-6xl items-center justify-end gap-6 px-4 py-2">
            @if ($school->phone)
                <a href="{{ $school->phone_href }}" class="hover:text-accent-300">📞 {{ $school->phone }}</a>
            @endif
            @if ($school->email)
                <a href="mailto:{{ $school->email }}" class="hover:text-accent-300">✉️ {{ $school->email }}</a>
            @endif
        </div>
    </div>

    {{-- Navbar --}}
    <header class="sticky top-0 z-40 border-b border-gray-200/70 bg-white/90 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                @if ($hasLogo)
                    <img src="{{ asset('images/logo.png') }}" alt="Logo sekolah" class="h-10 w-auto">
                @endif
                <span class="leading-tight">
                    <span class="block text-lg font-extrabold text-brand-700">SMP Ma'had Islam</span>
                    <span class="block text-[11px] font-semibold uppercase tracking-[0.3em] text-gray-500">Semarang</span>
                </span>
            </a>

            {{-- Menu desktop --}}
            <nav class="hidden items-center gap-1 md:flex">
                <a href="{{ route('home') }}"
                   class="rounded-full px-4 py-2 text-sm font-semibold transition {{ $link(request()->routeIs('home')) }}">Beranda</a>

                <div class="group relative">
                    <button type="button"
                            class="flex items-center gap-1 rounded-full px-4 py-2 text-sm font-semibold transition {{ $link(request()->routeIs('profil.*', 'employees.*')) }}">
                        Profil <span class="text-[10px]">▾</span>
                    </button>
                    <div class="invisible absolute left-0 top-full w-64 pt-2 opacity-0 transition group-focus-within:visible group-focus-within:opacity-100 group-hover:visible group-hover:opacity-100">
                        <div class="rounded-2xl border border-gray-100 bg-white p-2 shadow-xl">
                            @foreach ($profilePages as $p)
                                <a href="{{ route('profil.show', $p) }}"
                                   class="block rounded-xl px-4 py-2.5 text-sm text-gray-700 hover:bg-brand-50 hover:text-brand-700">{{ $p->title }}</a>
                            @endforeach
                            <a href="{{ route('employees.index') }}"
                               class="block rounded-xl px-4 py-2.5 text-sm text-gray-700 hover:bg-brand-50 hover:text-brand-700">Profil Guru dan Karyawan</a>
                        </div>
                    </div>
                </div>

                <a href="{{ route('albums.index') }}"
                   class="rounded-full px-4 py-2 text-sm font-semibold transition {{ $link(request()->routeIs('albums.*')) }}">Galeri Kegiatan</a>
                <a href="{{ route('ppdb.index') }}"
                   class="rounded-full px-4 py-2 text-sm font-semibold transition {{ $link(request()->routeIs('ppdb.*')) }}">Informasi PPDB</a>
                <a href="{{ route('posts.index') }}"
                   class="rounded-full px-4 py-2 text-sm font-semibold transition {{ $link(request()->routeIs('posts.*')) }}">Berita</a>
                <a href="{{ route('complaints.create') }}"
                   class="rounded-full px-4 py-2 text-sm font-semibold transition {{ $link(request()->routeIs('complaints.*')) }}">Layanan Pengaduan</a>
                <a href="{{ route('home') }}#kontak"
                   class="ml-2 rounded-full bg-accent-500 px-5 py-2 text-sm font-bold text-brand-950 transition hover:bg-accent-400">Kontak</a>
            </nav>

            {{-- Tombol menu HP --}}
            <button id="menu-toggle" type="button" aria-label="Buka menu"
                    class="rounded-lg p-2 text-gray-700 hover:bg-gray-100 md:hidden">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

        {{-- Menu HP --}}
        <div id="mobile-menu" class="hidden border-t border-gray-100 bg-white px-4 pb-4 md:hidden">
            <a href="{{ route('home') }}" class="block rounded-lg px-3 py-3 font-semibold text-gray-700">Beranda</a>
            <p class="px-3 pt-3 text-xs font-bold uppercase tracking-wider text-gray-400">Profil</p>
            @foreach ($profilePages as $p)
                <a href="{{ route('profil.show', $p) }}" class="block rounded-lg px-3 py-2.5 text-gray-700">{{ $p->title }}</a>
            @endforeach
            <a href="{{ route('employees.index') }}" class="block rounded-lg px-3 py-2.5 text-gray-700">Profil Guru dan Karyawan</a>
            <a href="{{ route('albums.index') }}" class="mt-2 block rounded-lg px-3 py-3 font-semibold text-gray-700">Galeri Kegiatan</a>
            <a href="{{ route('ppdb.index') }}" class="block rounded-lg px-3 py-3 font-semibold text-gray-700">Informasi PPDB</a>
            <a href="{{ route('posts.index') }}" class="block rounded-lg px-3 py-3 font-semibold text-gray-700">Berita</a>
            <a href="{{ route('complaints.create') }}" class="block rounded-lg px-3 py-3 font-semibold text-gray-700">Layanan Pengaduan</a>
            <a href="{{ route('home') }}#kontak" class="mt-2 block rounded-lg bg-accent-500 px-3 py-3 text-center font-bold text-brand-950">Kontak</a>
        </div>
    </header>

    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-8 sm:py-10">
        @yield('content')
    </main>

    {{-- 7. Footer --}}
    <footer class="mt-16 bg-brand-950 text-brand-100/80">
        <div class="h-1.5 bg-gradient-to-r from-brand-500 via-accent-500 to-brand-500"></div>

        <div class="mx-auto grid max-w-6xl gap-10 px-4 py-14 sm:grid-cols-2 lg:grid-cols-4">

            {{-- Identitas --}}
            <div class="sm:col-span-2 lg:col-span-1">
                <div class="flex items-center gap-3">
                    @if ($hasLogo)
                        <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white p-1.5">
                            <img src="{{ asset('images/logo.png') }}" alt="Logo sekolah" class="max-h-full w-auto">
                        </span>
                    @endif
                    <div class="leading-tight">
                        <p class="text-lg font-extrabold text-white">SMP Ma'had Islam</p>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.3em] text-accent-400">Semarang</p>
                    </div>
                </div>

                <p class="mt-4 text-sm leading-relaxed">
                    Membangun generasi yang berilmu, berakhlak, dan berprestasi.
                </p>

                @if ($socials)
                    <div class="mt-5 flex flex-wrap gap-2">
                        @foreach ($socials as $name => $url)
                            <a href="{{ $url }}" target="_blank" rel="noopener"
                               class="rounded-full bg-white/10 px-3.5 py-1.5 text-xs font-semibold text-white transition hover:bg-accent-500 hover:text-brand-950">{{ $name }}</a>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Profil --}}
            <div>
                <p class="font-bold text-white">Profil</p>
                <span class="mt-2 block h-0.5 w-8 rounded-full bg-accent-500"></span>
                <ul class="mt-4 space-y-2.5 text-sm">
                    @foreach ($profilePages as $p)
                        <li><a href="{{ route('profil.show', $p) }}" class="transition hover:text-accent-300">{{ $p->title }}</a></li>
                    @endforeach
                    <li><a href="{{ route('employees.index') }}" class="transition hover:text-accent-300">Guru dan Karyawan</a></li>
                </ul>
            </div>

            {{-- Layanan --}}
            <div>
                <p class="font-bold text-white">Layanan</p>
                <span class="mt-2 block h-0.5 w-8 rounded-full bg-accent-500"></span>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <li><a href="{{ route('albums.index') }}" class="transition hover:text-accent-300">Galeri Kegiatan</a></li>
                    <li><a href="{{ route('ppdb.index') }}" class="transition hover:text-accent-300">Informasi PPDB</a></li>
                    <li><a href="{{ route('posts.index') }}" class="transition hover:text-accent-300">Berita</a></li>
                    <li><a href="{{ route('complaints.create') }}" class="transition hover:text-accent-300">Layanan Pengaduan</a></li>
                    <li><a href="{{ route('complaints.track') }}" class="transition hover:text-accent-300">Cek Status Pengaduan</a></li>
                </ul>
            </div>

            {{-- Kontak --}}
            <div>
                <p class="font-bold text-white">Kontak</p>
                <span class="mt-2 block h-0.5 w-8 rounded-full bg-accent-500"></span>
                <ul class="mt-4 space-y-3 text-sm">
                    @if ($school->address)
                        <li class="flex gap-2">
                            <span>📍</span>
                            <a href="{{ $school->directions_url }}" target="_blank" rel="noopener"
                               class="transition hover:text-accent-300">{{ $school->address }}</a>
                        </li>
                    @endif
                    @if ($school->phone)
                        <li class="flex gap-2">
                            <span>📞</span>
                            <a href="{{ $school->phone_href }}" class="transition hover:text-accent-300">{{ $school->phone }}</a>
                        </li>
                    @endif
                    @if ($school->whatsapp_url)
                        <li class="flex gap-2">
                            <span>💬</span>
                            <a href="{{ $school->whatsapp_url }}" target="_blank" rel="noopener"
                               class="transition hover:text-accent-300">WhatsApp</a>
                        </li>
                    @endif
                    @if ($school->email)
                        <li class="flex gap-2">
                            <span>✉️</span>
                            <a href="mailto:{{ $school->email }}" class="break-all transition hover:text-accent-300">{{ $school->email }}</a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>

        <div class="border-t border-white/10">
            <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-2 px-4 py-5 text-xs text-brand-100/60 sm:flex-row">
                <p>© {{ date('Y') }} SMP Ma'had Islam Semarang. Semua hak dilindungi.</p>
                <a href="#top" class="font-semibold text-brand-100/80 transition hover:text-accent-300">Kembali ke atas ↑</a>
            </div>
        </div>
    </footer>

    {{-- Tombol melayang kembali ke atas --}}
    <button id="to-top" type="button" aria-label="Kembali ke atas"
            class="invisible fixed bottom-6 right-6 z-40 h-12 w-12 rounded-full bg-accent-500 text-xl font-bold text-brand-950 opacity-0 shadow-lg transition hover:bg-accent-400">↑</button>

    <script>
        document.getElementById('menu-toggle').addEventListener('click', function () {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });

        (function () {
            const btn = document.getElementById('to-top');

            function toggle() {
                const show = window.scrollY > 400;
                btn.classList.toggle('invisible', ! show);
                btn.classList.toggle('opacity-0', ! show);
            }

            window.addEventListener('scroll', toggle, { passive: true });
            btn.addEventListener('click', function () {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
            toggle();
        })();
    </script>
</body>
</html>