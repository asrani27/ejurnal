<?php

namespace App\Repositories\Contracts;

interface ManuscriptRepositoryInterface
{
    public function findById(int $id);
    public function findByManuscriptNo(string $manuscriptNo);
    public function getByAuthor(int $authorId, array $filters = []);
    public function getByStatus(string $status, array $filters = []);
    public function getPendingReview();
    public function create(array $data);
    public function update(int $id, array $data);
    public function delete(int $id);
    public function changeStatus(int $id, string $status, ?string $remarks = null);
}
