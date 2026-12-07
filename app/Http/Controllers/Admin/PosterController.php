<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\ProfileImageService;
use Illuminate\Http\Request;

class PosterController extends Controller
{
    public function edit()
    {
        $poster = Setting::getPosterData();
        return view('admin.poster.edit', compact('poster'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'poster_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'poster_judul' => ['nullable', 'string', 'max:150'],
            'poster_deskripsi' => ['nullable', 'string', 'max:500'],
            'poster_tombol_teks' => ['nullable', 'string', 'max:60'],
            'poster_tombol_url' => ['nullable', 'string', 'max:255'],
            'poster_aktif' => ['nullable', 'boolean'],
            'reset_default' => ['nullable', 'boolean'],
        ], [
            'poster_image.image' => 'File poster harus berupa gambar.',
            'poster_image.mimes' => 'Format gambar poster harus JPG, JPEG, PNG, atau WEBP.',
            'poster_image.max' => 'Ukuran file poster maksimal 4 MB.',
        ]);

        $currentImage = Setting::getValue('poster_image', 'images/poster-dr-mooy.jpg');

        if ($request->boolean('reset_default')) {
            ProfileImageService::delete($currentImage);
            Setting::setValue('poster_image', 'images/poster-dr-mooy.jpg');
        }

        if ($request->hasFile('poster_image')) {
            $newPath = ProfileImageService::store($request->file('poster_image'), 'uploads/posters', $currentImage);
            Setting::setValue('poster_image', $newPath);
        }

        Setting::setValue('poster_aktif', $request->boolean('poster_aktif') ? '1' : '0');
        Setting::setValue('poster_judul', strip_tags(trim((string) ($validated['poster_judul'] ?? ''))));
        Setting::setValue('poster_deskripsi', strip_tags(trim((string) ($validated['poster_deskripsi'] ?? ''))));
        Setting::setValue('poster_tombol_teks', strip_tags(trim((string) ($validated['poster_tombol_teks'] ?? ''))));
        Setting::setValue('poster_tombol_url', trim((string) ($validated['poster_tombol_url'] ?? '')));
        Setting::setValue('poster_version', (string) time());

        return redirect()->route('admin.poster.edit')->with('success', 'Pengaturan dan gambar poster pembuka website berhasil diperbarui!');
    }
}
