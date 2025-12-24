<?php

namespace App\Repositories;

use App\Models\Assignment;

class AssignmentRepository implements AssignmentRepositoryInterface
{
    public function store(array $data): Assignment
    {
        return Assignment::create($data);
    }

    public function findById(int $id): ?Assignment
    {
        return Assignment::find($id);
    }

    public function delete(int $id): bool
    {
        $assignment = $this->findById($id);
        return $assignment ? $assignment->delete() : false;
    }

    public function search(array $criteria): \Illuminate\Database\Eloquent\Collection
    {
        $query = Assignment::query();

        if (isset($criteria['course_id'])) {
            $query->where('course_id', $criteria['course_id']);
        }

        if (isset($criteria['title'])) {
            $query->where('title', 'like', '%' . $criteria['title'] . '%');
        }

        return $query->get();
    }
}