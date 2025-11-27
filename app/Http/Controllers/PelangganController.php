<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Barang;
use App\Http\Requests\StorePelangganRequest;
use App\Http\Requests\UpdatePelangganRequest;

class PelangganController extends Controller
{
    /**
     * Menampilkan daftar semua pelanggan yang menggunakan aplikasi
     */
    public function index(Request $request)
    {
        $query = User::query()->withCount('favoritBarangs');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $pelanggans = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        $totalPelanggans = User::count();
        $pelangganBulanIni = User::where('created_at', '>=', now()->startOfMonth())->count();
        $usersWithFavorit = User::withCount('favoritBarangs')->get();
        $totalFavorit = $usersWithFavorit->sum('favorit_barangs_count');
        $rataRataFavorit = $totalPelanggans > 0 ? round($totalFavorit / $totalPelanggans, 1) : 0;

        return view('pelanggan.index', [
            'pelanggans' => $pelanggans,
            'totalPelanggans' => $totalPelanggans,
            'pelangganBulanIni' => $pelangganBulanIni,
            'totalFavorit' => $totalFavorit,
            'rataRataFavorit' => $rataRataFavorit,
            'search' => $search,
            'statusFilter' => $status,
        ]);
    }

    public function store(StorePelangganRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password'] ?? '12345678');

        $pelanggan = User::create($data);

        return redirect()->route('pelanggan.index')->with('success', "Pelanggan {$pelanggan->name} berhasil ditambahkan.");
    }

    public function update(UpdatePelangganRequest $request, User $pelanggan)
    {
        $data = $request->validated();

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $pelanggan->update($data);

        return redirect()->route('pelanggan.index')->with('success', "Profil {$pelanggan->name} diperbarui.");
    }

    public function destroy(User $pelanggan)
    {
        if ($pelanggan->id === optional(Auth::user())->id) {
            return redirect()->route('pelanggan.index')->with('error', 'Anda tidak bisa menghapus akun sendiri.');
        }

        $pelanggan->delete();

        return redirect()->route('pelanggan.index')->with('success', "Pelanggan {$pelanggan->name} telah dihapus.");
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
