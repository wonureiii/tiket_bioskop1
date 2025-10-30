<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tiket extends Model
{
    protected $fillable = [
        'transaksi_id','kursi_id','jadwal_id','status','code_ticket'
    ];

    public function transaksi()
    {
        return $this->belongsTo(Transaksi_Pemesanan::class, 'transaksi_id');
    }

    public function kursi()
    {
        return $this->belongsTo(Kursi::class, 'kursi_id');
    }

    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class, 'jadwal_id');
    }
}
