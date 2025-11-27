<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;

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

    public function getImageUrlAttribute(): string
    {
        if ($this->gambar && Storage::disk('public')->exists($this->gambar)) {
            try {
                return route('media.show', ['path' => $this->gambar]);
            } catch (\Throwable $e) {
                // fallback below
            }
        }

        return asset('assets/img/default-150x150.png');
    }
}
