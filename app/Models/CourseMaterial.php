<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseMaterial extends Model
{
    use HasFactory;

    protected $fillable = [
        'university_id',
        'course_id',
        'material_type',
        'filename',
        's3_url',
        'is_public',
        'created_at',
        'updated_at',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function getPresignedUrl()
    {
        // Logic to generate a presigned URL for secure access
    }
}