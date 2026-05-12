<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksi';

    protected $fillable = [
        'user_id',
        'nomor_transaksi',
        'nama_pelanggan',
        'subtotal',
        'pajak',
        'diskon',
        'total',
        'bayar',
        'kembalian',
        'metode_pembayaran',
        'status',
        'catatan',
    ];

    protected $casts = [
        'subtotal'  => 'decimal:2',
        'pajak'     => 'decimal:2',
        'diskon'    => 'decimal:2',
        'total'     => 'decimal:2',
        'bayar'     => 'decimal:2',
        'kembalian' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function detail()
    {
        return $this->hasMany(DetailTransaksi::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'selesai'      => 'Selesai',
            'pending'      => 'Pending',
            'dibatalkan'   => 'Dibatalkan',
            'dikembalikan' => 'Dikembalikan',
            default        => ucfirst($this->status),
        };
    }

    public function getStatusClassAttribute(): string
    {
        return match ($this->status) {
            'selesai'      => 'status-completed',
            'pending'      => 'status-pending',
            'dibatalkan'   => 'status-cancelled',
            'dikembalikan' => 'status-refunded',
            default        => 'status-completed',
        };
    }

    public function getMetodeLabelAttribute(): string
    {
        return match ($this->metode_pembayaran) {
            'tunai'        => 'Tunai',
            'transfer'     => 'Transfer Bank',
            'kartu_debit'  => 'Kartu Debit',
            'kartu_kredit' => 'Kartu Kredit',
            'qris'         => 'QRIS',
            default        => ucfirst($this->metode_pembayaran),
        };
    }

    public static function generateNomor(): string
    {
        $prefix = 'TXN-';
        $last   = static::latest()->first();
        $number = $last ? ((int) substr($last->nomor_transaksi, strlen($prefix))) + 1 : 10001;
        return $prefix . str_pad($number, 5, '0', STR_PAD_LEFT);
    }
}
