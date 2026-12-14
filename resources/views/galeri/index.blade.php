@extends('layouts.app')
@section('title', 'Galeri Kegiatan')

@section('content')
    <x-page-header title="Galeri Kegiatan" subtitle="Momen dan kegiatan di SMP Ma'had Islam Semarang" />

    <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($albums as $album)
            <x-album-card :album="$album" />
        @empty
            <p class="text-gray-500">Belum ada album.</p>
        @endforelse
    </div>

    <div class="mt-8">{{ $albums->links() }}</div>
@endsection