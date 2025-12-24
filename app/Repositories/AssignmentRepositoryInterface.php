<?php

namespace App\Repositories;

interface AssignmentRepositoryInterface
{
    public function store(array $data);

    public function findById(int $id);

    public function delete(int $id);

    public function search(array $criteria);
}