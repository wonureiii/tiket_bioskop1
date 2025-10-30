<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksi_pemesanan';

    protected $fillable = [
        'user_id','jadwal_id','tanggal_transaksi','total_harga','status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class, 'transaksi_id');
    }

    public function laporanKeuangan()
    {
        return $this->hasOne(LaporanKeuangan::class, 'transaksi_id');
    }
}
