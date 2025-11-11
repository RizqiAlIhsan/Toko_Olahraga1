<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Barang;

class PelangganController extends Controller
{
    /**
     * Menampilkan daftar semua pelanggan yang menggunakan aplikasi
     */
    public function index()
    {
        // Ambil semua user dengan informasi jumlah favorit
        $pelanggans = User::withCount('favoritBarangs')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        // Statistik untuk dashboard
        $totalPelanggans = User::count();
        $pelangganBulanIni = User::where('created_at', '>=', now()->startOfMonth())->count();
        
        // Hitung total favorit dari semua user (lebih efisien)
        $usersWithFavorit = User::withCount('favoritBarangs')->get();
        $totalFavorit = $usersWithFavorit->sum('favorit_barangs_count');
        $rataRataFavorit = $totalPelanggans > 0 ? round($totalFavorit / $totalPelanggans, 1) : 0;

        return view('pelanggan.index', compact('pelanggans', 'totalPelanggans', 'pelangganBulanIni', 'totalFavorit', 'rataRataFavorit'));
    }

    /**
     * Menambahkan produk ke favorit
     */
    public function tambahFavorit($barangId)
    {
        $user = Auth::user();
        if (!$user) {
            $user = User::first();
            if (!$user) {
                return redirect('/login')->with('error', 'Silakan login terlebih dahulu');
            }
        }

        $barang = Barang::findOrFail($barangId);

        // Cek apakah sudah ada di favorit
        if (!$user->favoritBarangs()->where('barang_id', $barangId)->exists()) {
            $user->favoritBarangs()->attach($barangId);
            return back()->with('success', 'Produk berhasil ditambahkan ke favorit');
        }

        return back()->with('info', 'Produk sudah ada di favorit');
    }

    /**
     * Menghapus produk dari favorit
     */
    public function hapusFavorit($barangId)
    {
        $user = Auth::user();
        if (!$user) {
            $user = User::first();
            if (!$user) {
                return redirect('/login')->with('error', 'Silakan login terlebih dahulu');
            }
        }

        $user->favoritBarangs()->detach($barangId);

        return back()->with('success', 'Produk berhasil dihapus dari favorit');
    }
}
