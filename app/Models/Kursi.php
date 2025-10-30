<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kursi extends Model
{
    protected $fillable = ['studio_id','nama','status','jadwal_id'];

    public function studio()
    {
        return $this->belongsTo(Studio::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class, 'kursi_id');
    }

    public function jadwals()
    {
        return $this->belogsTo(Jadwal::class, 'kursi_id');
    }
}
