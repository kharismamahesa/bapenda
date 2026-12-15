<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SamsatProfil extends Model
{
    use HasFactory;

    protected $table = 'samsat_profil';

    protected $fillable = [
        'kantor_id',
        'nama_pimpinan',
        'jabatan_pimpinan',
        'foto_pimpinan',
        'hero_website',
        'sambutan',
        'telepon',
        'whatsapp',
        'email',
        'alamat',
        'jam_layanan',
        'latitude',
        'longitude',
        'facebook_url',
        'instagram_url',
        'tiktok_url',
        'youtube_url',
        'maps_url',
    ];

    protected $casts = [
        'kantor_id' => 'integer',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public function getFotoPimpinanUrlAttribute(): string
    {
        return $this->resolveImageUrl($this->foto_pimpinan);
    }

    public function getHeroWebsiteUrlAttribute(): string
    {
        return $this->resolveImageUrl($this->hero_website);
    }

    private function resolveImageUrl(?string $path): string
    {
        if (! $path) {
            return asset('images/no-image.svg');
        }

        if (preg_match('/^https?:\/\//i', $path)) {
            return $path;
        }

        $relative = ltrim(str_replace('\\', '/', $path), '/');
        $candidates = array_unique([
            $relative,
            'uploads/samsat-profil/'.$relative,
        ]);

        foreach ($candidates as $candidate) {
            if (file_exists(public_path($candidate))) {
                return asset($candidate);
            }
        }

        return asset('images/no-image.svg');
    }
}
