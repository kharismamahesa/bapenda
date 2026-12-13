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
        if (! $this->foto_pimpinan) {
            return asset('images/no-image.svg');
        }

        if (preg_match('/^https?:\/\//i', $this->foto_pimpinan)) {
            return $this->foto_pimpinan;
        }

        $relative = ltrim(str_replace('\\', '/', $this->foto_pimpinan), '/');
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
