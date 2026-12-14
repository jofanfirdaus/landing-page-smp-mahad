@extends('layouts.app')
@section('title', 'Cek Status Pengaduan')

@section('content')
    <x-page-header title="Cek Status Pengaduan" subtitle="Masukkan kode tiket untuk melihat perkembangan pengaduan Anda" />

    <div class="mx-auto mt-8 max-w-xl">
        <form method="POST" action="{{ route('complaints.lookup') }}"
              class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
            @csrf
            <label for="ticket_code" class="text-sm font-semibold text-gray-700">Kode tiket</label>
            <div class="mt-1 flex gap-3">
                <input id="ticket_code" name="ticket_code" type="text" placeholder="ADU-XXXXXXXX"
                       value="{{ old('ticket_code', $complaint?->ticket_code) }}"
                       class="w-full rounded-xl border-gray-300 px-4 py-2.5 text-sm uppercase shadow-sm focus:border-brand-600 focus:ring-brand-600">
                <button type="submit"
                        class="rounded-xl bg-brand-700 px-6 text-sm font-bold text-white transition hover:bg-brand-800">Cek</button>
            </div>
            @error('ticket_code') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        </form>

        @if ($complaint)
            @php
                $badge = match ($complaint->status) {
                    'selesai' => 'bg-brand-100 text-brand-800',
                    'diproses' => 'bg-amber-100 text-amber-800',
                    default => 'bg-gray-100 text-gray-700',
                };
            @endphp
            <div class="mt-6 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <p class="font-bold tracking-wider text-gray-900">{{ $complaint->ticket_code }}</p>
                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $badge }}">
                        {{ \App\Models\Complaint::STATUSES[$complaint->status] ?? $complaint->status }}
                    </span>
                </div>

                <p class="mt-1 text-xs text-gray-500">
                    {{ \App\Models\Complaint::CATEGORIES[$complaint->category] ?? $complaint->category }}
                    · dikirim {{ $complaint->created_at->translatedFormat('d F Y') }}
                </p>

                <h2 class="mt-4 text-lg font-bold text-gray-900">{{ $complaint->subject }}</h2>

                <div class="mt-5 rounded-xl bg-brand-50 p-4 ring-1 ring-brand-100">
                    <p class="text-sm font-bold text-brand-900">Tanggapan sekolah</p>
                    @if ($complaint->reply)
                        <p class="mt-1 whitespace-pre-line text-sm text-brand-900">{{ $complaint->reply }}</p>
                        <p class="mt-2 text-xs text-brand-700">{{ $complaint->replied_at?->translatedFormat('d F Y') }}</p>
                    @else
                        <p class="mt-1 text-sm text-brand-800">Belum ada tanggapan. Pengaduan Anda sedang kami tinjau.</p>
                    @endif
                </div>
            </div>
        @endif
    </div>
@endsection