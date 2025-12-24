<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class UploadToS3Job implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $file;
    protected $universityId;
    protected $courseId;
    protected $materialType;

    public function __construct($file, $universityId, $courseId, $materialType)
    {
        $this->file = $file;
        $this->universityId = $universityId;
        $this->courseId = $courseId;
        $this->materialType = $materialType;
    }

    public function handle()
    {
        $path = "{$this->universityId}/courses/{$this->courseId}/{$this->materialType}/" . $this->file->getClientOriginalName();
        
        // Store the file in S3
        Storage::disk('s3')->put($path, file_get_contents($this->file), 'public');
    }
}