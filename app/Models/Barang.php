<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Barang extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'kategori',
        'harga',
        'stok',
        'deskripsi',
        'gambar',
    ];

    /**
     * Relasi many-to-many untuk users yang memfavoritkan produk ini
     */
    public function usersFavorit()
    {
        return $this->belongsToMany(User::class, 'user_favorit_barangs', 'barang_id', 'user_id')
            ->withTimestamps();
    }
}
