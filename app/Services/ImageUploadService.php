<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class ImageUploadService
{
    public function store(UploadedFile $file, string $folder = 'pendaftaran', int $maxWidth = 600): string
    {
        $image = (new ImageManager(new Driver()))
            ->read($file->getRealPath())
            ->scaleDown(width: $maxWidth)
            ->toWebp(75);

        $path = $folder . '/' . Str::uuid() . '.webp';
        Storage::disk('public')->put($path, (string) $image);

        return $path;
    }

    public function delete(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}