<?php

namespace App\Repositories;

use App\Models\Submission;

class SubmissionRepository implements SubmissionRepositoryInterface
{
    public function store(array $data): Submission
    {
        return Submission::create($data);
    }

    public function findById(int $id): ?Submission
    {
        return Submission::find($id);
    }

    public function findByAssignmentId(int $assignmentId)
    {
        return Submission::where('assignment_id', $assignmentId)->get();
    }

    public function delete(int $id): bool
    {
        $submission = $this->findById($id);
        return $submission ? $submission->delete() : false;
    }

    public function update(int $id, array $data): ?Submission
    {
        $submission = $this->findById($id);
        if ($submission) {
            $submission->update($data);
            return $submission;
        }
        return null;
    }
}