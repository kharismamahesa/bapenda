<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SamsatLayananKomponen extends Model
{
    use HasFactory;

    protected $table = 'samsat_layanan_komponen';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'id_layanan',
        'komponen',
        'uraian',
        'keterangan',
    ];

    protected $casts = [
        'id_layanan' => 'integer',
    ];

    public function layanan(): BelongsTo
    {
        return $this->belongsTo(SamsatLayanan::class, 'id_layanan', 'id');
    }
}
