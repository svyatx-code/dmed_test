<?php

namespace App\Jobs;

use App\Models\UserFile;
use App\Service\ImageService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Bus\Batchable;

class CompressImageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, Batchable;

    public function __construct(public int $fileId)
    {
    }

    public function handle(ImageService $imageService)
    {
        try {
            $file = UserFile::findOrFail($this->fileId);
        } catch (\Exception $e) {
            $this->fail($e);
            return false;
        }
        if (strtolower((string)$file->mime_type) !== 'image/webp')
            $imageService->compressImage($file);
        return true;
    }
}
