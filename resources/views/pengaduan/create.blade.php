@extends('layouts.app')
@section('title', 'Layanan Pengaduan')

@php
    $input = 'mt-1 w-full rounded-xl border-gray-300 px-4 py-2.5 text-sm shadow-sm focus:border-brand-600 focus:ring-brand-600';
@endphp

@section('content')
    <x-page-header title="Layanan Pengaduan" subtitle="Sampaikan keluhan, saran, atau laporan Anda kepada sekolah" />

    <div class="mx-auto mt-8 max-w-3xl">
        <div class="mb-6 rounded-2xl bg-amber-50 p-4 text-sm leading-relaxed text-amber-900 ring-1 ring-amber-100">
            Nama dan kontak boleh dikosongkan jika ingin melapor tanpa identitas. Setelah mengirim, Anda akan
            mendapat <strong>kode tiket</strong> untuk memantau tanggapan sekolah. Untuk keadaan darurat,
            hubungi sekolah langsung di <a href="tel:0243541642" class="font-semibold underline">(024) 3541642</a>.
        </div>

        <form method="POST" action="{{ route('complaints.store') }}"
              class="space-y-5 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100 sm:p-8">
            @csrf

            {{-- Honeypot: jangan diisi --}}
            <div class="hidden" aria-hidden="true">
                <input type="text" name="website" tabindex="-1" autocomplete="off">
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="name" class="text-sm font-semibold text-gray-700">Nama (opsional)</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" class="{{ $input }}">
                    @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="contact" class="text-sm font-semibold text-gray-700">No. HP / email (opsional)</label>
                    <input id="contact" name="contact" type="text" value="{{ old('contact') }}" class="{{ $input }}">
                    @error('contact') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="category" class="text-sm font-semibold text-gray-700">Kategori</label>
                <select id="category" name="category" class="{{ $input }}">
                    <option value="">Pilih kategori</option>
                    @foreach (\App\Models\Complaint::CATEGORIES as $value => $label)
                        <option value="{{ $value }}" @selected(old('category') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('category') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="subject" class="text-sm font-semibold text-gray-700">Judul</label>
                <input id="subject" name="subject" type="text" value="{{ old('subject') }}" class="{{ $input }}">
                @error('subject') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="message" class="text-sm font-semibold text-gray-700">Isi pengaduan</label>
                <textarea id="message" name="message" rows="6" class="{{ $input }}">{{ old('message') }}</textarea>
                @error('message') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3">
                <a href="{{ route('complaints.track') }}" class="text-sm font-semibold text-brand-700 hover:underline">
                    Sudah punya kode tiket? Cek status
                </a>
                <button type="submit"
                        class="rounded-full bg-brand-700 px-8 py-3 font-bold text-white transition hover:bg-brand-800">
                    Kirim pengaduan
                </button>
            </div>
        </form>
    </div>
@endsection