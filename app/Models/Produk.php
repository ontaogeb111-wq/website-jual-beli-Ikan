<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $fillable = [
        'peternak_id', 'kategori_id', 'nama', 'harga_per_kg', 'stok_kg',
        'deskripsi', 'foto', 'tanggal_panen', 'status',
    ];

    protected $casts = ['tanggal_panen' => 'date'];

    public function peternak()
    {
        return $this->belongsTo(User::class, 'peternak_id');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function items()
    {
        return $this->hasMany(PesananItem::class);
    }
}
