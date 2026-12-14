<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Complaint extends Model
{
    public const CATEGORIES = [
        'akademik' => 'Akademik',
        'fasilitas' => 'Sarana dan prasarana',
        'pelayanan' => 'Pelayanan sekolah',
        'perundungan' => 'Perundungan / kekerasan',
        'saran' => 'Saran',
        'lainnya' => 'Lainnya',
    ];

    public const STATUSES = [
        'baru' => 'Diterima',
        'diproses' => 'Sedang diproses',
        'selesai' => 'Selesai',
    ];

    protected $fillable = [
        'name', 'contact', 'category', 'subject', 'message', 'status', 'reply', 'replied_at',
    ];

    protected $casts = ['replied_at' => 'datetime'];

    protected static function booted(): void
    {
        static::creating(function (self $complaint) {
            if (blank($complaint->ticket_code)) {
                do {
                    $code = 'ADU-'.Str::upper(Str::random(8));
                } while (static::where('ticket_code', $code)->exists());

                $complaint->ticket_code = $code;
            }
        });

        static::saving(function (self $complaint) {
            if ($complaint->isDirty('reply') && filled($complaint->reply)) {
                $complaint->replied_at = now();
            }
        });
    }
}