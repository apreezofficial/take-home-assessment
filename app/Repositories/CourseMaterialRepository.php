<?php

namespace App\Repositories;

use App\Models\CourseMaterial;
use Illuminate\Support\Facades\Storage;

class CourseMaterialRepository implements CourseMaterialRepositoryInterface
{
    public function store(array $data)
    {
        // Store the course material in the database
        return CourseMaterial::create($data);
    }

    public function findByCourse($courseId)
    {
        // Retrieve course materials for a specific course
        return CourseMaterial::where('course_id', $courseId)->get();
    }

    public function delete($id)
    {
        // Find the course material by ID and delete it
        $material = CourseMaterial::findOrFail($id);
        Storage::disk($material->is_assignment ? 'private' : 'public')->delete($material->path);
        return $material->delete();
    }

    public function search($query)
    {
        // Search for course materials based on a query
        return CourseMaterial::where('title', 'like', '%' . $query . '%')->get();
    }
}