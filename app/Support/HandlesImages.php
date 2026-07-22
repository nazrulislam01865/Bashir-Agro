<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

final class HandlesImages
{
    public static function store(?UploadedFile $file, string $directory, ?string $current = null): ?string
    {
        if (! $file) {
            return $current;
        }

        self::delete($current);

        return $file->store($directory, 'public');
    }

    public static function delete(?string $path): void
    {
        if (! $path || self::isExternal($path) || str_starts_with($path, 'public:')) {
            return;
        }

        Storage::disk('public')->delete($path);
    }

    public static function url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (str_starts_with($path, 'public:')) {
            return asset(substr($path, 7));
        }

        return self::isExternal($path) ? $path : Storage::disk('public')->url($path);
    }

    private static function isExternal(string $path): bool
    {
        return str_starts_with($path, 'http://') || str_starts_with($path, 'https://');
    }
}
