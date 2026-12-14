<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ComplaintController extends Controller
{
    public function create()
    {
        return view('pengaduan.create');
    }

    public function store(Request $request)
    {
        // Honeypot: kolom tersembunyi ini hanya diisi oleh bot.
        if ($request->filled('website')) {
            return redirect()->route('complaints.create');
        }

        $data = $request->validate([
            'name' => ['nullable', 'string', 'max:100'],
            'contact' => ['nullable', 'string', 'max:100'],
            'category' => ['required', Rule::in(array_keys(Complaint::CATEGORIES))],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:20', 'max:3000'],
        ], [
            'required' => ':attribute wajib diisi.',
            'in' => ':attribute tidak valid.',
            'min.string' => ':attribute minimal :min karakter.',
            'max.string' => ':attribute maksimal :max karakter.',
        ], [
            'name' => 'Nama',
            'contact' => 'Kontak',
            'category' => 'Kategori',
            'subject' => 'Judul',
            'message' => 'Isi pengaduan',
        ]);

        $complaint = Complaint::create($data);

        return redirect()->route('complaints.success')->with('ticket_code', $complaint->ticket_code);
    }

    public function success()
    {
        $code = session('ticket_code');

        if (! $code) {
            return redirect()->route('complaints.create');
        }

        return view('pengaduan.berhasil', compact('code'));
    }

    public function track()
    {
        return view('pengaduan.cek', ['complaint' => null]);
    }

    public function lookup(Request $request)
    {
        $request->validate([
            'ticket_code' => ['required', 'string', 'max:30'],
        ], [
            'required' => 'Kode tiket wajib diisi.',
        ]);

        $code = Str::upper(trim($request->input('ticket_code')));
        $complaint = Complaint::where('ticket_code', $code)->first();

        if (! $complaint) {
            return back()->withInput()->withErrors(['ticket_code' => 'Kode tiket tidak ditemukan.']);
        }

        return view('pengaduan.cek', compact('complaint'));
    }
}