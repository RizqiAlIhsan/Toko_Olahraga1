<?php

namespace App\Http\Controllers;

use App\Models\Jenis;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class JenisCrudController extends Controller
{
    public function index()
    {
        $items = Jenis::query()->orderBy('nama')->paginate(12);
        return view('jenis.admin.index', compact('items'));
    }

    public function create()
    {
        return view('jenis.admin.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100', 'unique:jenis,nama'],
            'ikon' => ['nullable', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        $validated['slug'] = Str::slug($validated['nama']);
        // pastikan slug unik
        $suffix = 1;
        $base = $validated['slug'];
        while (Jenis::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $base.'-'.$suffix++;
        }

        Jenis::create($validated);
        return redirect()->route('jenisCrud.index')->with('success', 'Jenis berhasil ditambahkan.');
    }

    public function edit(Jenis $jenis)
    {
        return view('jenis.admin.edit', compact('jenis'));
    }

    public function update(Request $request, Jenis $jenis)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100', 'unique:jenis,nama,'.$jenis->id],
            'ikon' => ['nullable', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        // update slug jika nama berubah
        if ($validated['nama'] !== $jenis->nama) {
            $slug = Str::slug($validated['nama']);
            $suffix = 1; $base = $slug;
            while (Jenis::where('slug', $slug)->where('id', '!=', $jenis->id)->exists()) {
                $slug = $base.'-'.$suffix++;
            }
            $validated['slug'] = $slug;
        }

        $jenis->update($validated);
        return redirect()->route('jenisCrud.index')->with('success', 'Jenis berhasil diperbarui.');
    }

    public function destroy(Jenis $jenis)
    {
        $jenis->delete();
        return redirect()->route('jenisCrud.index')->with('success', 'Jenis berhasil dihapus.');
    }
}


