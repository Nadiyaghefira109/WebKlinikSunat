<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;

class ProfileImageService
{
    /**
     * Simpan file gambar yang diunggah ke folder publik uploads dan hapus file lama jika ada.
     */
    public static function store(UploadedFile $file, string $directory = 'uploads/avatars', ?string $oldPath = null): string
    {
        $cleanDir = trim(str_replace('\\', '/', $directory), '/');
        $targetDir = public_path(str_replace('/', DIRECTORY_SEPARATOR, $cleanDir));

        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $extension = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'jpg');
        $filename = uniqid('img_', true) . '.' . $extension;
        $destPath = $targetDir . DIRECTORY_SEPARATOR . $filename;

        $content = file_get_contents($file->getRealPath());
        if ($content === false || file_put_contents($destPath, $content) === false) {
            throw new \RuntimeException("Gagal menyimpan file gambar ke {$destPath}");
        }

        if ($oldPath && $oldPath !== "{$cleanDir}/{$filename}") {
            self::delete($oldPath);
        }

        return "{$cleanDir}/{$filename}";
    }

    /**
     * Hapus file gambar hasil upload lama dengan aman (hanya dalam folder uploads/).
     */
    public static function delete(?string $relativePath): void
    {
        if (empty($relativePath) || !str_starts_with($relativePath, 'uploads/')) {
            return;
        }

        $fullPath = public_path($relativePath);
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }

    /**
     * Kembalikan URL publik gambar jika file tersedia.
     */
    public static function resolveUrl(?string $relativePath): ?string
    {
        if (empty($relativePath)) {
            return null;
        }

        if (str_starts_with($relativePath, 'http://') || str_starts_with($relativePath, 'https://')) {
            return $relativePath;
        }

        return is_file(public_path($relativePath)) ? asset($relativePath) : null;
    }
}
