<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Jenis;
use Illuminate\Http\Request;

class JenisController extends Controller
{
  public function index(Request $request)
  {
    // Ambil daftar Jenis dari tabel jenis
    $categories = Jenis::query()->orderBy('nama')->get();

    // Hitung jumlah barang per kategori berdasarkan nama jenis
    $counts = Barang::query()
      ->whereNotNull('kategori')
      ->where('kategori', '!=', '')
      ->selectRaw('kategori, COUNT(*) as total')
      ->groupBy('kategori')
      ->pluck('total', 'kategori');

    return view('jenis.index', [
      'categories' => $categories,
      'counts' => $counts,
    ]);
  }

  public function show(string $slug)
  {
    // Temukan Jenis berdasarkan slug
    $jenis = Jenis::where('slug', $slug)->firstOrFail();
    $kategori = $jenis->nama;

    // Ambil barang berdasarkan kategori (case-insensitive ke nama jenis)
    $barangs = Barang::query()
      ->whereNotNull('kategori')
      ->whereRaw('LOWER(kategori) = ?', [mb_strtolower($kategori)])
      ->latest()
      ->paginate(12)
      ->withQueryString();

    return view('jenis.show', [
      'kategori' => $kategori,
      'barangs' => $barangs,
    ]);
  }
}


