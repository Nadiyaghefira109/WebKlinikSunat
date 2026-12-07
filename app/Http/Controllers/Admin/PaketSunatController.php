<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaketSunat;
use Illuminate\Http\Request;

class PaketSunatController extends Controller
{
    public function index()
    {
        $pakets = PaketSunat::withCount('pendaftarans')->orderBy('harga', 'asc')->get();
        return view('admin.paket.index', compact('pakets'));
    }

    public function create()
    {
        return view('admin.paket.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_paket' => 'required|string|max:150',
            'metode' => 'required|string|max:150',
            'kategori_usia' => 'required|string|max:100',
            'harga' => 'required|numeric|min:0',
            'estimasi_durasi' => 'required|string|max:50',
            'deskripsi' => 'required|string',
            'fasilitas' => 'required|string',
            'keunggulan' => 'nullable|string|max:200',
            'badge' => 'nullable|string|max:50',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        PaketSunat::create($validated);

        return redirect()->route('admin.paket.index')->with('success', 'Paket sunat baru berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $paket = PaketSunat::findOrFail($id);
        return view('admin.paket.edit', compact('paket'));
    }

    public function update(Request $request, int $id)
    {
        $paket = PaketSunat::findOrFail($id);

        $validated = $request->validate([
            'nama_paket' => 'required|string|max:150',
            'metode' => 'required|string|max:150',
            'kategori_usia' => 'required|string|max:100',
            'harga' => 'required|numeric|min:0',
            'estimasi_durasi' => 'required|string|max:50',
            'deskripsi' => 'required|string',
            'fasilitas' => 'required|string',
            'keunggulan' => 'nullable|string|max:200',
            'badge' => 'nullable|string|max:50',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $paket->update($validated);

        return redirect()->route('admin.paket.index')->with('success', "Paket {$paket->nama_paket} berhasil diperbarui.");
    }

    public function destroy(int $id)
    {
        $paket = PaketSunat::findOrFail($id);
        $paket->delete();

        return redirect()->route('admin.paket.index')->with('success', 'Paket sunat berhasil dihapus.');
    }
}
