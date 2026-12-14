@extends('layouts.app')
@section('title', $page->title)

@section('content')
    <x-page-header :title="$page->title" />

    <article class="prose-content mt-6 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100 sm:p-10">
        {!! $page->content !!}
    </article>
@endsection