<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    protected $table = 'slider';

    protected $fillable = [
        'gambar',
        'judul_putih',
        'judul_kuning',
        'subjudul',
        'urutan',
        'status',
    ];

    protected $casts = [
        'urutan' => 'integer',
        'status' => 'boolean',
    ];

    public function getGambarUrlAttribute()
    {
        return $this->resolveImageUrl($this->gambar)
            ?? asset('images/no-image.svg');
    }

    protected function resolveImageUrl($file)
    {
        if (! $file) {
            return null;
        }

        if (preg_match('/^https?:\/\//i', $file)) {
            return $file;
        }

        $relative = ltrim(str_replace('\\', '/', $file), '/');
        $candidates = array_unique([
            $relative,
            'uploads/slider/'.$relative,
        ]);

        foreach ($candidates as $path) {
            if (file_exists(public_path($path))) {
                return asset($path);
            }
        }

        return null;
    }
}
