<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode', 'pembeli_id', 'alamat_kirim', 'metode_bayar', 'ongkir', 'total', 'status',
    ];

    public function pembeli()
    {
        return $this->belongsTo(User::class, 'pembeli_id');
    }

    public function items()
    {
        return $this->hasMany(PesananItem::class);
    }
}
