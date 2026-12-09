<?php

namespace App\Repositories\Contracts;

interface BaseRepositoryInterface
{
    public function paginate(int $perPage = 10);
    public function findById($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
}