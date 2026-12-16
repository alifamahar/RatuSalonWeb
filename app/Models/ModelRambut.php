<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelRambut extends Model
{
    protected $table = 'hairstyles';

    protected $fillable = [
        'nama_model',
        'deskripsi',
        'gambar_referensi',
        'gambar_warna',
        'thumbnail',
    ];
}
