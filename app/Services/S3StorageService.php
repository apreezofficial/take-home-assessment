<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;

class S3StorageService
{
    protected $disk;

    public function __construct()
    {
        $this->disk = Storage::disk('s3');
    }

    public function upload($path, $file)
    {
        return $this->disk->putFileAs($path, $file, $file->getClientOriginalName());
    }

    public function delete($path)
    {
        return $this->disk->delete($path);
    }

    public function generatePresignedUrl($path, $expiration = '+15 minutes')
    {
        return $this->disk->temporaryUrl($path, now()->addMinutes(15));
    }

    public function exists($path)
    {
        return $this->disk->exists($path);
    }

    public function get($path)
    {
        return $this->disk->get($path);
    }
}