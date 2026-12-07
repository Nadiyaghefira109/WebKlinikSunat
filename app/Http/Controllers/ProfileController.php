<?php

namespace App\Http\Controllers;

use App\Services\ProfileImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class ProfileController extends Controller
{
    /**
     * Tampilkan halaman profil dan pengelolaan keamanan akun.
     */
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    /**
     * Perbarui data identitas profil pengguna.
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:pengguna,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:20'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'hapus_avatar' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email ini sudah terdaftar untuk pengguna lain.',
            'avatar.image' => 'File foto profil harus berupa gambar.',
            'avatar.mimes' => 'Format foto profil harus JPG, JPEG, PNG, atau WEBP.',
            'avatar.max' => 'Ukuran foto profil maksimal 2 MB.',
        ]);

        $data = [
            'name' => strip_tags(trim($validated['name'])),
            'email' => strtolower(trim($validated['email'])),
            'phone' => !empty($validated['phone']) ? strip_tags(trim($validated['phone'])) : null,
        ];

        $dokterProfile = $user->isDokter() ? $user->dokterProfile : null;

        if ($request->boolean('hapus_avatar')) {
            ProfileImageService::delete($user->avatar);
            $data['avatar'] = null;
            if ($dokterProfile) {
                ProfileImageService::delete($dokterProfile->foto);
                $dokterProfile->update(['foto' => null]);
            }
        }

        if ($request->hasFile('avatar')) {
            $oldAvatar = $user->avatar;
            $newPath = ProfileImageService::store($request->file('avatar'), 'uploads/avatars', $oldAvatar);
            $data['avatar'] = $newPath;

            if ($dokterProfile) {
                if ($dokterProfile->foto && $dokterProfile->foto !== $oldAvatar) {
                    ProfileImageService::delete($dokterProfile->foto);
                }
                $dokterProfile->update(['foto' => $newPath]);
            }
        }

        $user->update($data);

        return redirect()->route('profile.edit')->with('success', 'Informasi dan foto profil akun Anda berhasil diperbarui!');
    }

    /**
     * Ubah kata sandi akun dengan proteksi keamanan ketat.
     */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        // Rate Limiter: Maksimal 5 percobaan ubah sandi per menit per IP/User
        $throttleKey = 'change-password|' . $user->id . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()->withErrors([
                'current_password' => "Terlalu banyak percobaan penggantian kata sandi. Silakan tunggu {$seconds} detik lagi.",
            ]);
        }

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'different:current_password',
            ],
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib dimasukkan.',
            'password.required' => 'Kata sandi baru wajib dimasukkan.',
            'password.min' => 'Kata sandi baru minimal harus 8 karakter demi keamanan.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
            'password.different' => 'Kata sandi baru harus berbeda dari kata sandi lama.',
        ]);

        // Verifikasi kata sandi saat ini
        if (!Hash::check($validated['current_password'], $user->password)) {
            RateLimiter::hit($throttleKey, 60);
            throw ValidationException::withMessages([
                'current_password' => 'Kata sandi saat ini yang Anda masukkan salah.',
            ]);
        }

        // Perbarui kata sandi dengan hash bcrypt aman
        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        // Bersihkan pembatas laju percobaan
        RateLimiter::clear($throttleKey);

        return redirect()->route('profile.edit')->with('success', 'Kata sandi akun Anda berhasil diperbarui dengan aman!');
    }
}
