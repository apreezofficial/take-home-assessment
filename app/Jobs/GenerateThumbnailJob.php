<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Intervention\Image\Facades\Image;
use Storage;

class GenerateThumbnailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $filePath;
    protected $thumbnailPath;

    public function __construct($filePath, $thumbnailPath)
    {
        $this->filePath = $filePath;
        $this->thumbnailPath = $thumbnailPath;
    }

    public function handle()
    {
        // Generate thumbnail using Intervention Image
        $image = Image::make($this->filePath);
        $image->resize(300, 200); // Resize to thumbnail dimensions
        $image->save($this->thumbnailPath);
        
        // Optionally, you can upload the thumbnail to S3
        Storage::disk('s3')->put($this->thumbnailPath, $image->stream());
    }
}