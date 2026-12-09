<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SamsatBerita extends Model
{
    use HasFactory;

    protected $table = 'samsat_berita';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'judul',
        'link',
        'berita',
        'cover',
        'author',
        'created_date',
        'created_id',
        'kantor_id',
        'status',
    ];

    protected $casts = [
        'created_date' => 'datetime',
        'created_id' => 'integer',
        'kantor_id' => 'integer',
        'status' => 'integer',
    ];

    public function getCoverUrlAttribute(): string
    {
        if (! $this->cover) {
            return asset('images/no-image.svg');
        }

        if (preg_match('/^https?:\/\//i', $this->cover)) {
            return $this->cover;
        }

        $relative = ltrim(str_replace('\\', '/', $this->cover), '/');
        $candidates = array_unique([
            $relative,
            'uploads/samsat-berita/'.$relative,
            'uploads/berita/'.$relative,
        ]);

        foreach ($candidates as $candidate) {
            if (file_exists(public_path($candidate))) {
                return asset($candidate);
            }
        }

        return asset('images/no-image.svg');
    }
}
