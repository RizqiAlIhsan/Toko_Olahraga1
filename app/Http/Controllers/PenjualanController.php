<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Models\Barang;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\User;

class PenjualanController extends Controller
{
    /**
     * Tampilkan halaman penjualan dengan daftar produk
     */
    public function index()
    {
        $barangs = Barang::where('stok', '>', 0)->paginate(12);
        $cart = session()->get('cart', []);
        $cartCount = count($cart);
        $cartTotal = array_sum(array_column($cart, 'subtotal'));

        return view('penjualan.index', compact('barangs', 'cartCount', 'cartTotal'));
    }

    /**
     * Tambahkan produk ke keranjang
     */
    public function addToCart(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        if ($barang->stok < 1) {
            return back()->with('error', 'Stok produk habis');
        }

        $cart = session()->get('cart', []);
        $jumlah = (int) $request->input('jumlah', 1);

        if ($jumlah > $barang->stok) {
            return back()->with('error', 'Jumlah melebihi stok yang tersedia');
        }

        // Jika produk sudah ada di keranjang, update jumlah
        if (isset($cart[$id])) {
            $cart[$id]['jumlah'] += $jumlah;
            if ($cart[$id]['jumlah'] > $barang->stok) {
                return back()->with('error', 'Jumlah melebihi stok yang tersedia');
            }
            $cart[$id]['subtotal'] = $cart[$id]['jumlah'] * $cart[$id]['harga_satuan'];
        } else {
            // Tambahkan produk baru ke keranjang
            $cart[$id] = [
                'id' => $barang->id,
                'nama' => $barang->nama,
                'harga_satuan' => $barang->harga,
                'jumlah' => $jumlah,
                'subtotal' => $barang->harga * $jumlah,
                'stok' => $barang->stok,
            ];
        }

        session()->put('cart', $cart);
        return back()->with('success', 'Produk berhasil ditambahkan ke keranjang');
    }

    /**
     * Tampilkan keranjang
     */
    public function cart()
    {
        $cart = session()->get('cart', []);
        $cartTotal = array_sum(array_column($cart, 'subtotal'));

        return view('penjualan.cart', compact('cart', 'cartTotal'));
    }

    /**
     * Update jumlah produk di keranjang
     */
    public function updateCart(Request $request, $id)
    {
        $cart = session()->get('cart', []);

        if (!isset($cart[$id])) {
            return back()->with('error', 'Produk tidak ditemukan di keranjang');
        }

        $jumlah = (int) $request->input('jumlah', 1);

        if ($jumlah < 1) {
            unset($cart[$id]);
            session()->put('cart', $cart);
            return back()->with('success', 'Produk dihapus dari keranjang');
        }

        if ($jumlah > $cart[$id]['stok']) {
            return back()->with('error', 'Jumlah melebihi stok yang tersedia');
        }

        $cart[$id]['jumlah'] = $jumlah;
        $cart[$id]['subtotal'] = $cart[$id]['harga_satuan'] * $jumlah;

        session()->put('cart', $cart);
        return back()->with('success', 'Keranjang berhasil diperbarui');
    }

    /**
     * Hapus produk dari keranjang
     */
    public function removeFromCart($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
            return back()->with('success', 'Produk dihapus dari keranjang');
        }

        return back()->with('error', 'Produk tidak ditemukan di keranjang');
    }

    /**
     * Proses checkout
     */
    public function checkout(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('penjualan.index')->with('error', 'Keranjang kosong');
        }

        // Hitung total sebelum diskon
        $totalSebelumDiskon = array_sum(array_column($cart, 'subtotal'));

        // Ambil kode diskon (opsional)
        $kodeDiskon = trim((string) $request->input('kode_diskon'));
        $diskonNominal = 0;

        // Terapkan diskon jika kode valid
        if ($kodeDiskon === 'AuraBelanja11.11') {
            $diskonNominal = (int) floor($totalSebelumDiskon * 0.30); // 30%
        }

        $totalSetelahDiskon = max($totalSebelumDiskon - $diskonNominal, 0);

        $request->validate([
            'total_bayar' => 'required|numeric|min:' . $totalSetelahDiskon,
        ]);

        $user = Auth::user();
        if (!$user) {
            $user = User::first();
        }

        $totalHarga = $totalSetelahDiskon;
        $totalBayar = (int) $request->input('total_bayar');
        $kembalian = $totalBayar - $totalHarga;

        if ($kembalian < 0) {
            return back()->with('error', 'Uang pembayaran tidak mencukupi');
        }

        // Cek stok sebelum checkout
        foreach ($cart as $item) {
            $barang = Barang::find($item['id']);
            if (!$barang || $barang->stok < $item['jumlah']) {
                return back()->with('error', 'Stok ' . $item['nama'] . ' tidak mencukupi');
            }
        }

        // Buat transaksi penjualan
        $penjualan = Penjualan::create([
            'user_id' => $user->id,
            'no_transaksi' => Penjualan::generateNoTransaksi(),
            'tanggal_penjualan' => now(),
            'total_harga' => $totalHarga,
            'total_bayar' => $totalBayar,
            'kembalian' => $kembalian,
            'status' => 'selesai',
            'kode_diskon' => $diskonNominal > 0 ? $kodeDiskon : null,
            'diskon_nominal' => $diskonNominal,
        ]);

        // Simpan detail penjualan dan update stok
        foreach ($cart as $item) {
            DetailPenjualan::create([
                'penjualan_id' => $penjualan->id,
                'barang_id' => $item['id'],
                'jumlah' => $item['jumlah'],
                'harga_satuan' => $item['harga_satuan'],
                'subtotal' => $item['subtotal'],
            ]);

            // Kurangi stok
            $barang = Barang::find($item['id']);
            $barang->stok -= $item['jumlah'];
            $barang->save();
        }

        // Hapus keranjang
        session()->forget('cart');

        return redirect()->route('penjualan.struk', $penjualan->id)
            ->with('success', 'Pembelian berhasil!');
    }

    /**
     * Tampilkan struk pembelian
     */
    public function struk($id)
    {
        $penjualan = Penjualan::with(['detailPenjualans.barang', 'user'])->findOrFail($id);

        return view('penjualan.struk', compact('penjualan'));
    }

    /**
     * Hapus semua item dari keranjang
     */
    public function clearCart()
    {
        session()->forget('cart');
        return back()->with('success', 'Keranjang berhasil dikosongkan');
    }
}
