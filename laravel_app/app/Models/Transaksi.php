<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_transaksi',
        'barang_id',
        'jenis_transaksi',
        'jumlah',
        'neto',          // Tambahan baru
        'kemasan',       // Tambahan baru
        'nama_penerima',
        'no_wa',
        'diskon',
        'ppn',
        'tanggal_transaksi',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}