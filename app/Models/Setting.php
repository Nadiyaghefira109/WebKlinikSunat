<?php

namespace App\Models;

use App\Services\ProfileImageService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Setting extends Model
{
    protected $table = 'pengaturan';

    protected $fillable = ['key', 'value'];

    public static function getValue(string $key, mixed $default = null): mixed
    {
        try {
            if (!Schema::hasTable((new static)->getTable())) {
                return $default;
            }
            $setting = static::where('key', $key)->first();
            return $setting ? $setting->value : $default;
        } catch (\Throwable $e) {
            return $default;
        }
    }

    public static function setValue(string $key, mixed $value): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => (string) $value]
        );
    }

    public static function isAntreanAktif(): bool
    {
        return static::getValue('antrean_aktif', '1') === '1';
    }

    public static function getPosterData(): array
    {
        $isEnabled = static::getValue('poster_aktif', '1') === '1';
        $imagePath = static::getValue('poster_image', 'images/poster-dr-mooy.jpg');
        $imageUrl = ProfileImageService::resolveUrl($imagePath);

        return [
            'aktif' => $isEnabled && !empty($imageUrl),
            'is_enabled' => $isEnabled,
            'image_path' => $imagePath,
            'image_url' => $imageUrl,
            'is_custom' => !empty($imagePath) && str_starts_with($imagePath, 'uploads/'),
            'judul' => (string) static::getValue('poster_judul', ''),
            'deskripsi' => (string) static::getValue('poster_deskripsi', ''),
            'tombol_teks' => (string) static::getValue('poster_tombol_teks', ''),
            'tombol_url' => (string) static::getValue('poster_tombol_url', route('pendaftaran.create')),
            'version' => (string) static::getValue('poster_version', '1'),
        ];
    }
}
