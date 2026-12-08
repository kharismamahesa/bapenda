<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SamsatFaqKategori extends Model
{
    use HasFactory;

    protected $table = 'samsat_faq_kategori';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'kategori',
        'keterangan',
        'created_datetime',
        'created_by',
    ];

    protected $casts = [
        'created_datetime' => 'datetime',
        'created_by' => 'integer',
    ];

    public function faqs(): HasMany
    {
        return $this->hasMany(SamsatFaq::class, 'id_kategori_faq', 'id');
    }
}
