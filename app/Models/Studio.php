<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Studio extends Model
{
    protected $fillable = ['nama','kapasitas'];

    public function kursis()
    {
        return $this->hasMany(Kursi::class);
    }

    public function films()
    {
        return $this->hasMany(Film::class);
    }

    public function jadwals()
    {
        return $this->hasMany(Jadwal::class);
    }
}