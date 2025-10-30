<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Harga extends Model
{
    protected $table = 'harga_tickets';
    protected $fillable = ['jenis_hari','harga'];

    public function jadwals()
    {
        return $this->hasMany(Jadwal::class, 'harga_ticket_id');
    }
}
