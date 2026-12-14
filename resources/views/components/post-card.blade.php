@props(['post'])

<a href="{{ route('posts.show', $post) }}"
   class="group flex flex-col overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-gray-100 transition hover:-translate-y-1 hover:shadow-lg">
    <div class="aspect-video overflow-hidden bg-gradient-to-br from-brand-100 to-brand-200">
        @if ($post->cover)
            <img src="{{ asset('storage/'.$post->cover) }}" alt="{{ $post->title }}"
                 class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
        @endif
    </div>
    <div class="flex flex-1 flex-col p-5">
        <p class="text-xs font-semibold text-brand-600">{{ $post->published_at->translatedFormat('d F Y') }}</p>
        <h3 class="mt-1 line-clamp-2 text-lg font-bold leading-snug text-gray-900">{{ $post->title }}</h3>
        <p class="mt-2 line-clamp-3 text-sm text-gray-600">
            {{ $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->content), 140) }}
        </p>
        <span class="mt-auto pt-4 text-sm font-semibold text-brand-700 group-hover:underline">Baca selengkapnya →</span>
    </div>
</a>