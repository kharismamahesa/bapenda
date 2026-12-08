<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SamsatLayanan extends Model
{
    use HasFactory;

    protected $table = 'samsat_layanan';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'jenis_layanan',
        'keterangan',
        'kantor_id',
    ];

    protected $casts = [
        'kantor_id' => 'integer',
    ];

    public function komponen(): HasMany
    {
        return $this->hasMany(SamsatLayananKomponen::class, 'id_layanan', 'id');
    }
}
