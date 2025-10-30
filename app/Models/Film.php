<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
   
    use HasFactory;

    protected $table = 'films'; // ← huruf "s" di akhir penting!

    protected $fillable = [
        'studio_id',
        'judul',
        'genre',
        'durasi',
        'rating_usia',
        'deskripsi',
        'poster',
        'status',
        'tanggal_mulai',
    ];
}
