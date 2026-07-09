<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sewa extends Model
{
    protected $fillable = ['user_id', 'barang_id', 'jumlah_sewa', 'status'];

    public function barang() {
        return $this->belongsTo(Barang::class);
    }
}