<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PeternakProfile extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'nama_kolam', 'lokasi', 'komoditas'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
