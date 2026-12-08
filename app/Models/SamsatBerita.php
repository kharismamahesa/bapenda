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
}
