<?php

namespace App\Repositories;

interface SubmissionRepositoryInterface
{
    public function store(array $data);
    
    public function findById($id);
    
    public function findByAssignment($assignmentId);
    
    public function delete($id);
    
    public function updateGrade($id, $grade);
}