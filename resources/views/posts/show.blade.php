@extends('layouts.app')
@section('title', $post->title)

@section('content')
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('posts.index') }}" class="text-sm font-semibold text-brand-700 hover:underline">← Semua berita</a>

        <x-page-header class="mt-3"
                       :title="$post->title"
                       :meta="$post->published_at->translatedFormat('d F Y').' · '.$post->author->name" />

        @if ($post->cover)
            <img src="{{ asset('storage/'.$post->cover) }}" alt="{{ $post->title }}"
                 class="mt-6 w-full rounded-2xl object-cover shadow-sm">
        @endif

        <article class="prose-content mt-6 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100 sm:p-8">
            {!! $post->content !!}
        </article>
    </div>
@endsection