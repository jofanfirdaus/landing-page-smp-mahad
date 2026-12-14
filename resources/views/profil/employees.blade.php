@extends('layouts.app')
@section('title', 'Profil Guru dan Karyawan')

@section('content')
    <x-page-header title="Profil Guru dan Karyawan" subtitle="Tenaga pendidik dan kependidikan SMP Ma'had Islam Semarang" />

    @foreach (['Guru' => $teachers, 'Karyawan' => $staff] as $label => $people)
        @if ($people->isNotEmpty())
            <h2 class="mb-4 mt-10 text-2xl font-extrabold text-gray-900">{{ $label }}</h2>
            <div class="grid grid-cols-2 gap-5 sm:grid-cols-3 lg:grid-cols-4">
                @foreach ($people as $person)
                    <div class="rounded-2xl bg-white p-5 text-center shadow-sm ring-1 ring-gray-100 transition hover:-translate-y-1 hover:shadow-lg">
                        @if ($person->photo)
                            <img src="{{ asset('storage/'.$person->photo) }}" alt="{{ $person->name }}"
                                 class="mx-auto h-28 w-28 rounded-full object-cover ring-4 ring-brand-100">
                        @else
                            <div class="mx-auto flex h-28 w-28 items-center justify-center rounded-full bg-brand-100 text-4xl font-bold text-brand-700 ring-4 ring-brand-50">
                                {{ \Illuminate\Support\Str::of($person->name)->substr(0, 1)->upper() }}
                            </div>
                        @endif
                        <h3 class="mt-4 font-bold leading-snug text-gray-900">{{ $person->name }}</h3>
                        <p class="mt-1 text-sm text-gray-500">{{ $person->position }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    @endforeach

    @if ($teachers->isEmpty() && $staff->isEmpty())
        <p class="mt-8 text-gray-500">Data belum tersedia.</p>
    @endif
@endsection