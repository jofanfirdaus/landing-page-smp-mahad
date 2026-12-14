@props(['title', 'subtitle' => null, 'meta' => null])

<header {{ $attributes->merge(['class' => 'relative overflow-hidden rounded-3xl bg-gradient-to-br from-brand-800 to-brand-600 px-6 py-10 text-center text-white sm:py-14']) }}>
    <div class="absolute -right-16 -top-16 h-56 w-56 rounded-full bg-white/10"></div>
    <div class="absolute -bottom-20 -left-10 h-48 w-48 rounded-full bg-amber-300/20 blur-2xl"></div>

    <div class="relative">
        @if ($meta)
            <span class="inline-block rounded-full bg-white/15 px-3 py-1 text-xs font-medium">{{ $meta }}</span>
        @endif
        <h1 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">{{ $title }}</h1>
        @if ($subtitle)
            <p class="mx-auto mt-2 max-w-2xl text-brand-100">{{ $subtitle }}</p>
        @endif
    </div>
</header>