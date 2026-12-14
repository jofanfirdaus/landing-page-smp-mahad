@extends('layouts.app')
@section('title', 'Informasi PPDB')

@section('content')
    <x-page-header title="Informasi PPDB" subtitle="Informasi Penerimaan Peserta Didik Baru SMP Ma'had Islam Semarang" />

    <div class="mt-8 grid gap-6 {{ $brochures->count() > 1 ? 'md:grid-cols-2' : 'mx-auto max-w-3xl' }}">
        @forelse ($brochures as $brochure)
            <article class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-gray-100">
                @if ($brochure->is_pdf)
                    <div class="flex h-48 items-center justify-center bg-gradient-to-br from-brand-100 to-brand-200">
                        <span class="rounded-2xl bg-white px-6 py-4 text-2xl font-extrabold text-brand-700 shadow">PDF</span>
                    </div>
                @else
                    <div class="bg-gray-100">
                        <img src="{{ $brochure->url }}" alt="{{ $brochure->title }}"
                             class="brochure-img mx-auto max-h-[80vh] w-full cursor-pointer object-contain">
                    </div>
                @endif

                <div class="p-5">
                    <h2 class="text-lg font-bold text-gray-900">{{ $brochure->title }}</h2>
                    @if ($brochure->description)
                        <p class="mt-1 text-sm text-gray-600">{{ $brochure->description }}</p>
                    @endif

                    <div class="mt-4 flex flex-wrap gap-3">
                        <a href="{{ $brochure->url }}" target="_blank" rel="noopener"
                           class="rounded-full bg-brand-700 px-5 py-2 text-sm font-semibold text-white transition hover:bg-brand-800">
                            {{ $brochure->is_pdf ? 'Buka brosur' : 'Lihat ukuran penuh' }}
                        </a>
                        <a href="{{ $brochure->url }}" download
                           class="rounded-full border border-brand-700 px-5 py-2 text-sm font-semibold text-brand-700 transition hover:bg-brand-50">
                            Unduh
                        </a>
                    </div>
                </div>
            </article>
        @empty
            <p class="text-center text-gray-500">Informasi PPDB belum tersedia.</p>
        @endforelse
    </div>

    <div class="mt-10 rounded-2xl bg-brand-50 p-6 text-center ring-1 ring-brand-100">
        <p class="font-bold text-brand-900">Ada pertanyaan seputar pendaftaran?</p>
        <p class="mt-1 text-sm text-brand-800">
            Hubungi sekolah di
            <a href="tel:0243541642" class="font-semibold underline">(024) 3541642</a>
            atau
            <a href="mailto:mahadislam82@gmail.com" class="font-semibold underline">mahadislam82@gmail.com</a>
        </p>
    </div>

    <div id="lightbox" class="fixed inset-0 z-50 hidden cursor-pointer items-center justify-center bg-black/80 p-4">
        <img id="lightbox-img" src="" alt="" class="max-h-full max-w-full rounded-lg">
    </div>

    <script>
        const box = document.getElementById('lightbox');
        const boxImg = document.getElementById('lightbox-img');

        document.querySelectorAll('.brochure-img').forEach(function (img) {
            img.addEventListener('click', function () {
                boxImg.src = img.src;
                box.classList.remove('hidden');
                box.classList.add('flex');
            });
        });

        function closeBox() {
            box.classList.add('hidden');
            box.classList.remove('flex');
        }

        box.addEventListener('click', closeBox);
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeBox();
        });
    </script>
@endsection