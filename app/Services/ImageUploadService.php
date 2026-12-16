<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ImageUploadService
{
    public function upload(UploadedFile $file, string $folder)
    {
        $image = (new ImageManager(new Driver()))
            ->read ($file->getRealPath())
            ->scaleDown (width : 600)
            ->toWebp (75);
        $path = $folder .'/'. Str::uid() .'.webp';
        Storage::disk('public')->put($path,(string) $image);
        return $path;
    }
}