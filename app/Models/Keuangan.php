<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Keuangan extends Model
{
    protected $fillable = ['transaksi_id','tanggal','total_pemasukan'];

    public function transaksi()
    {
        return $this->belongsTo(TransaksiPemesanan::class, 'transaksi_id');
    }
}
