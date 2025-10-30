<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    protected $fillable = [
        'film_id','studio_id','harga_ticket_id','tanggal','jam_tayang'
    ];

    public function film()
    {
        return $this->belongsTo(Film::class);
    }

    public function studio()
    {
        return $this->belongsTo(Studio::class);
    }

    public function hargaTicket()
    {
        return $this->belongsTo(HargaTicket::class, 'harga_ticket_id');
    }

    public function transaksi()
    {
        return $this->hasMany(TransaksiPemesanan::class, 'jadwal_id');
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class, 'jadwal_id');
    }

    public function kursis()
    {
        return $this->hasMany(Kursi::class, 'kursi_id');
    }
}