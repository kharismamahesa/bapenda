<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SamsatFaq extends Model
{
    use HasFactory;

    protected $table = 'samsat_faq';

    protected $primaryKey = 'id_faq';

    public $timestamps = false;

    protected $fillable = [
        'judul',
        'informasi',
        'id_kategori_faq',
        'created_datetime',
        'created_by',
    ];

    protected $casts = [
        'id_kategori_faq' => 'integer',
        'created_datetime' => 'datetime',
        'created_by' => 'integer',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(SamsatFaqKategori::class, 'id_kategori_faq', 'id');
    }
}
