@extends('layouts.app')
@section('title', 'Pengaduan Terkirim')

@section('content')
    <div class="mx-auto max-w-xl rounded-3xl bg-white p-8 text-center shadow-sm ring-1 ring-gray-100 sm:p-10">
        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-brand-100 text-3xl text-brand-700">✓</div>
        <h1 class="mt-4 text-2xl font-extrabold text-gray-900">Pengaduan terkirim</h1>
        <p class="mt-2 text-gray-600">Terima kasih. Simpan kode tiket berikut untuk memantau tanggapan sekolah.</p>

        <div class="mt-6 rounded-2xl bg-brand-50 p-5 ring-1 ring-brand-100">
            <p id="ticket" class="text-3xl font-extrabold tracking-widest text-brand-800">{{ $code }}</p>
        </div>

        <p class="mt-3 text-sm text-amber-700">Kode ini hanya tampil sekali. Catat atau salin sekarang.</p>

        <div class="mt-6 flex flex-wrap justify-center gap-3">
            <button type="button" id="copy-btn"
                    class="rounded-full bg-brand-700 px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-800">
                Salin kode
            </button>
            <a href="{{ route('complaints.track') }}"
               class="rounded-full border border-brand-700 px-6 py-2.5 text-sm font-semibold text-brand-700 transition hover:bg-brand-50">
                Cek status
            </a>
        </div>
    </div>

    <script>
        document.getElementById('copy-btn').addEventListener('click', function () {
            const btn = this;
            navigator.clipboard.writeText(document.getElementById('ticket').textContent.trim()).then(function () {
                btn.textContent = 'Tersalin ✓';
            });
        });
    </script>
@endsection