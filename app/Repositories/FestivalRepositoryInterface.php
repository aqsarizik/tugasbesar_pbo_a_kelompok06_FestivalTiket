<?php

namespace App\Repositories;

use App\Models\Festival;

interface FestivalRepositoryInterface
{
    public function getAll();

    public function findById(int $id): ?Festival;

    public function create(array $data): Festival;

    public function update(int $id, array $data): ?Festival;

    public function delete(int $id): bool;
}
