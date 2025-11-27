<?php

namespace App\Http\Controllers;

use App\Models\PromoCode;
use Illuminate\Http\Request;

class PromoCodeController extends Controller
{
    /**
     * Tampilkan form pembuatan kode promo.
     */
    public function create()
    {
        $promoCodes = PromoCode::orderByDesc('created_at')->take(10)->get();

        return view('promo.create', compact('promoCodes'));
    }

    /**
     * Simpan kode promo baru.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|string|max:50|unique:promo_codes,code',
            'discount_percent' => 'required|integer|min:1|max:100',
            'is_active' => 'nullable|boolean',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
        ]);

        $data['code'] = strtoupper($data['code']);
        $data['is_active'] = $request->boolean('is_active', true);

        PromoCode::create($data);

        return redirect()
            ->route('promo.create')
            ->with('success', 'Kode promo berhasil dibuat.');
    }

    /**
     * Hapus kode promo.
     */
    public function destroy(PromoCode $promo)
    {
        $promo->delete();

        return redirect()
            ->route('promo.create')
            ->with('success', 'Kode promo berhasil dihapus.');
    }
}


