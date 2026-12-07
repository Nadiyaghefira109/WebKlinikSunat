<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use App\Services\ProfileImageService;
use Illuminate\Http\Request;

class DokterController extends Controller
{
    public function index()
    {
        $dokters = Dokter::with('user')->withCount('pendaftarans')->get();
        return view('admin.dokter.index', compact('dokters'));
    }

    public function create()
    {
        return view('admin.dokter.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:150',
            'gelar' => 'nullable|string|max:50',
            'spesialisasi' => 'required|string|max:150',
            'sip' => 'nullable|string|max:100',
            'no_hp' => 'nullable|string|max:20',
            'hari_praktik' => 'required|string|max:150',
            'jam_praktik' => 'required|string|max:100',
            'biografi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'foto.image' => 'File foto profil dokter harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto dokter maksimal 2 MB.',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('foto')) {
            $validated['foto'] = ProfileImageService::store($request->file('foto'), 'uploads/dokter');
        }

        Dokter::create($validated);

        return redirect()->route('admin.dokter.index')->with('success', 'Data tenaga medis berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $dokter = Dokter::with('user')->findOrFail($id);
        return view('admin.dokter.edit', compact('dokter'));
    }

    public function update(Request $request, int $id)
    {
        $dokter = Dokter::with('user')->findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:150',
            'gelar' => 'nullable|string|max:50',
            'spesialisasi' => 'required|string|max:150',
            'sip' => 'nullable|string|max:100',
            'no_hp' => 'nullable|string|max:20',
            'hari_praktik' => 'required|string|max:150',
            'jam_praktik' => 'required|string|max:100',
            'biografi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'hapus_foto' => 'nullable|boolean',
        ], [
            'foto.image' => 'File foto profil dokter harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto dokter maksimal 2 MB.',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $linkedUser = $dokter->user;

        if ($request->boolean('hapus_foto')) {
            ProfileImageService::delete($dokter->foto);
            $validated['foto'] = null;
            if ($linkedUser) {
                ProfileImageService::delete($linkedUser->avatar);
                $linkedUser->update(['avatar' => null]);
            }
        }

        if ($request->hasFile('foto')) {
            $oldFoto = $dokter->foto;
            $newPath = ProfileImageService::store($request->file('foto'), 'uploads/dokter', $oldFoto);
            $validated['foto'] = $newPath;

            if ($linkedUser) {
                if ($linkedUser->avatar && $linkedUser->avatar !== $oldFoto) {
                    ProfileImageService::delete($linkedUser->avatar);
                }
                $linkedUser->update(['avatar' => $newPath]);
            }
        }

        $dokter->update($validated);

        return redirect()->route('admin.dokter.index')->with('success', "Data {$dokter->nama_lengkap} berhasil diperbarui.");
    }

    public function destroy(int $id)
    {
        $dokter = Dokter::findOrFail($id);
        ProfileImageService::delete($dokter->foto);
        $dokter->delete();

        return redirect()->route('admin.dokter.index')->with('success', 'Data dokter berhasil dihapus.');
    }
}
