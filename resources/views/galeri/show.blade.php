@extends('layouts.app')
@section('title', $album->title)

@section('content')
    <a href="{{ route('albums.index') }}" class="text-sm font-semibold text-brand-700 hover:underline">← Semua album</a>

    <x-page-header class="mt-3"
                   :title="$album->title"
                   :meta="($album->event_date ? $album->event_date->translatedFormat('d F Y').' · ' : '').count($album->photos ?? []).' foto'" />

    @php $photos = $album->photos ?? []; @endphp

    @if (count($photos))
        <div class="mt-6 overflow-hidden rounded-2xl bg-gray-100">
            <img src="{{ asset('storage/'.$photos[0]) }}" alt="{{ $album->title }}"
                 class="gallery-photo mx-auto max-h-[75vh] w-full cursor-pointer object-contain">
        </div>

        @if (count($photos) > 1)
            <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
                @foreach (array_slice($photos, 1) as $photo)
                    <img src="{{ asset('storage/'.$photo) }}" alt="{{ $album->title }}"
                         class="gallery-photo aspect-[4/3] w-full cursor-pointer rounded-xl object-cover transition hover:opacity-90">
                @endforeach
            </div>
        @endif
    @else
        <p class="mt-6 text-gray-500">Album ini belum berisi foto.</p>
    @endif

    @if ($album->description)
        <section class="prose-content mt-6 w-full rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100 sm:p-8">
            @if (str_contains($album->description, '<'))
                {!! $album->description !!}
            @else
                <p class="whitespace-pre-line">{{ $album->description }}</p>
            @endif
        </section>
    @endif

    <div id="lightbox" class="fixed inset-0 z-50 hidden cursor-pointer items-center justify-center bg-black/80 p-4">
        <img id="lightbox-img" src="" alt="" class="max-h-full max-w-full rounded-lg">
    </div>

    <script>
        const box = document.getElementById('lightbox');
        const boxImg = document.getElementById('lightbox-img');

        document.querySelectorAll('.gallery-photo').forEach(function (img) {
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