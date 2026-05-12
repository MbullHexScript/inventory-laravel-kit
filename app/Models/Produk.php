<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produk';

    protected $fillable = [
        'kategori_id',
        'nama',
        'sku',
        'deskripsi',
        'harga',
        'stok',
        'stok_minimum',
        'gambar',
        'status',
    ];

    protected $casts = [
        'harga'        => 'decimal:2',
        'stok'         => 'integer',
        'stok_minimum' => 'integer',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function detailTransaksi()
    {
        return $this->hasMany(DetailTransaksi::class);
    }

    public function getStatusStokAttribute(): string
    {
        if ($this->stok <= 0) {
            return 'Habis';
        } elseif ($this->stok <= $this->stok_minimum) {
            return 'Stok Rendah';
        }
        return 'Tersedia';
    }

    public function getBadgeClassAttribute(): string
    {
        if ($this->stok <= 0) {
            return 'badge-out';
        } elseif ($this->stok <= $this->stok_minimum) {
            return 'badge-low';
        }
        return 'badge-in';
    }
}
