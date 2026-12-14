@extends('layouts.app')
@section('title', 'Berita')

@section('content')
    <x-page-header title="Berita" subtitle="Kabar dan informasi terbaru dari SMP Ma'had Islam Semarang" />

    <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($posts as $post)
            <x-post-card :post="$post" />
        @empty
            <p class="text-gray-500">Belum ada berita.</p>
        @endforelse
    </div>

    <div class="mt-8">{{ $posts->links() }}</div>
@endsection