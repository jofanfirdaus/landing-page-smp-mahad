@props(['album'])

<a href="{{ route('albums.show', $album) }}"
   class="group block overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-gray-100 transition hover:-translate-y-1 hover:shadow-lg">
    <div class="relative aspect-[4/3] overflow-hidden bg-gradient-to-br from-brand-100 to-brand-200">
        @if ($album->cover)
            <img src="{{ asset('storage/'.$album->cover) }}" alt="{{ $album->title }}"
                 class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
        @endif
        <span class="absolute bottom-3 right-3 rounded-full bg-black/60 px-2.5 py-1 text-xs font-medium text-white">
            {{ count($album->photos ?? []) }} foto
        </span>
    </div>
    <div class="p-5">
        @if ($album->event_date)
            <p class="text-xs font-semibold text-brand-600">{{ $album->event_date->translatedFormat('d F Y') }}</p>
        @endif
        <h3 class="mt-1 line-clamp-2 text-lg font-bold leading-snug text-gray-900">{{ $album->title }}</h3>
    </div>
</a>