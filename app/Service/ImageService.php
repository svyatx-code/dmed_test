<?php

namespace App\Service;

use App\Models\UserFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\Drivers\Gd\Driver;

class ImageService
{
    public function compressImage(UserFile $imageOriginal): void
    {
        ini_set('memory_limit', '512M');
        $disk = Storage::disk('local');
        $newExtension = 'webp';
        $manager = new ImageManager(new Driver());
        $oldPath = $imageOriginal->path;

        if ($oldPath === null || !$disk->exists($oldPath)) {
            throw new \Exception("Файл не найден: $oldPath");
        }

        $webp = $manager->decodePath($disk->path($oldPath))->fillTransparentAreas('#ffffff')
            ->encode(new WebpEncoder(quality: 85))->toString();

        $newPath = preg_replace('/(jpe?g|png|webp)+$/i', $newExtension, $oldPath);
        $newOriginalName = preg_replace('/(jpe?g|png|webp)+$/i', $newExtension, $imageOriginal->original_name);

        if (!$disk->put($newPath, $webp)) {
            throw new \Exception("Не удалось сохранить файл: $newPath");
        }

        $imageOriginal->update([
            'path'          => $newPath,
            'original_name' => $newOriginalName,
            'mime_type'     => $disk->mimeType($newPath),
            'size'          => $disk->size($newPath),
        ]);

        $disk->delete($oldPath);
    }
}
