<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Penjualan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'no_transaksi',
        'tanggal_penjualan',
        'total_harga',
        'total_bayar',
        'kembalian',
        'status',
    ];

    protected $casts = [
        'tanggal_penjualan' => 'date',
    ];

    /**
     * Relasi ke User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke DetailPenjualan
     */
    public function detailPenjualans()
    {
        return $this->hasMany(DetailPenjualan::class);
    }

    /**
     * Generate nomor transaksi
     */
    public static function generateNoTransaksi()
    {
        $date = now()->format('Ymd');
        $lastTransaction = self::where('no_transaksi', 'like', "TRX{$date}%")
            ->orderBy('no_transaksi', 'desc')
            ->first();

        if ($lastTransaction) {
            $lastNumber = (int) substr($lastTransaction->no_transaksi, -4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return "TRX{$date}" . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }
}
