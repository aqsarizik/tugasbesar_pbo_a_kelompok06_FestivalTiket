<?php

namespace App\Repositories;

use App\Models\Festival;

class FestivalRepository implements FestivalRepositoryInterface
{
    public function getAll()
    {
        return Festival::with('ticketCategories')->get();
    }

    public function findById(int $id): ?Festival
    {
        return Festival::with('ticketCategories')->find($id);
    }

    public function create(array $data): Festival
    {
        return Festival::create($data);
    }

    public function update(int $id, array $data): ?Festival
    {
        $festival = Festival::find($id);

        if (!$festival) {
            return null;
        }

        $festival->update($data);

        return $festival;
    }

    public function delete(int $id): bool
    {
        $festival = Festival::find($id);

        if (!$festival) {
            return false;
        }

        return $festival->delete();
    }
}
