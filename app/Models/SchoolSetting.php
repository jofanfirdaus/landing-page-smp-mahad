<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolSetting extends Model
{
    protected $fillable = [
        'student_count', 'principal_name', 'principal_photo', 'principal_greeting',
        'address', 'phone', 'whatsapp', 'email', 'maps_embed_url',
        'instagram_url', 'youtube_url', 'facebook_url',
    ];

    /** Pengaturan sekolah selalu satu baris; dibuat otomatis kalau belum ada. */
    public static function current(): self
    {
        return static::query()->first() ?? static::create(['student_count' => 0]);
    }

    public function getPhoneHrefAttribute(): ?string
    {
        return $this->phone ? 'tel:'.preg_replace('/[^0-9+]/', '', $this->phone) : null;
    }

    /** Nomor 0812... otomatis diubah ke format internasional 62812... */
    public function getWhatsappUrlAttribute(): ?string
    {
        if (! $this->whatsapp) {
            return null;
        }

        $number = preg_replace('/\D/', '', $this->whatsapp);

        if (str_starts_with($number, '0')) {
            $number = '62'.substr($number, 1);
        }

        return $number !== '' ? 'https://wa.me/'.$number : null;
    }

    /** Menerima URL embed langsung ataupun seluruh kode <iframe> dari Google Maps. */
    public function getMapsSrcAttribute(): ?string
    {
        $value = trim((string) $this->maps_embed_url);

        if ($value === '') {
            return null;
        }

        if (str_contains($value, '<iframe') && preg_match('/src=["\']([^"\']+)["\']/i', $value, $m)) {
            $value = $m[1];
        }

        $value = html_entity_decode($value);

        return str_starts_with($value, 'https://www.google.com/maps/embed') ? $value : null;
    }

    public function getDirectionsUrlAttribute(): ?string
    {
        return $this->address
            ? 'https://www.google.com/maps/search/?api=1&query='.urlencode($this->address)
            : null;
    }
}