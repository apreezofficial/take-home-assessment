<?php

namespace App\Repositories;

use App\Repositories\CourseMaterialRepositoryInterface;
use Illuminate\Support\Facades\Cache;

class CachedCourseRepository implements CourseMaterialRepositoryInterface
{
    protected $repository;

    public function __construct(CourseMaterialRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function store(array $data)
    {
        $courseMaterial = $this->repository->store($data);
        $this->clearCache($courseMaterial->course_id);
        return $courseMaterial;
    }

    public function findByCourse($courseId)
    {
        return Cache::remember("course.{$courseId}.materials", 120, function () use ($courseId) {
            return $this->repository->findByCourse($courseId);
        });
    }

    public function delete($id)
    {
        $courseMaterial = $this->repository->delete($id);
        $this->clearCache($courseMaterial->course_id);
        return $courseMaterial;
    }

    public function search($query)
    {
        return $this->repository->search($query);
    }

    protected function clearCache($courseId)
    {
        Cache::forget("course.{$courseId}.materials");
    }
}