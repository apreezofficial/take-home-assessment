<?php

namespace App\Repositories;

interface CourseMaterialRepositoryInterface
{
    public function store(array $data);
    
    public function findByCourse(int $courseId);
    
    public function delete(int $materialId);
    
    public function search(string $query);
}