<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

// Jalankan script ini dengan: php artisan tinker < database/scripts/fix_barang_gambar.php

// 1. Set semua gambar yang tidak ada file-nya menjadi null (agar fallback ke default)
DB::table('barangs')->get()->each(function ($barang) {
    if ($barang->gambar && !Storage::disk('public')->exists($barang->gambar)) {
        DB::table('barangs')->where('id', $barang->id)->update(['gambar' => null]);
        echo "Barang ID {$barang->id} gambar tidak ditemukan, direset ke null\n";
    }
});

// 2. (Opsional) Jika ingin set semua gambar ke null:
// DB::table('barangs')->update(['gambar' => null]);
// echo "Semua gambar direset ke null\n";

// 3. (Opsional) Jika ingin set gambar dummy untuk semua barang yang belum punya gambar:
// $dummy = 'barangs/dummy.jpg';
// if (!Storage::disk('public')->exists($dummy)) {
//     Storage::disk('public')->put($dummy, file_get_contents(public_path('assets/img/default-150x150.png')));
// }
// DB::table('barangs')->whereNull('gambar')->update(['gambar' => $dummy]);
// echo "Semua barang tanpa gambar diisi dummy\n";

// Selesai
