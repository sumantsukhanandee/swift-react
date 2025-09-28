<?php

namespace App\Services;

use App\Repositories\Interfaces\ShiftsRepositoryInterface;

class ShiftsService
{
    protected ShiftsRepositoryInterface $scheduleRepo;

    public function __construct(ShiftsRepositoryInterface $scheduleRepo)
    {
        $this->scheduleRepo = $scheduleRepo;
    }

    public function getAll(?float $minPrice = null, ?float $maxPrice = null)
{
    return $this->scheduleRepo->all($minPrice, $maxPrice);
}

    public function getById(int $id)
    {
        return $this->scheduleRepo->find($id);
    }

    public function store(array $data)
    {
        return $this->scheduleRepo->create($data);
    }

    public function update(int $id, array $data)
    {
        return $this->scheduleRepo->update($id, $data);
    }

    public function destroy(int $id)
    {
        return $this->scheduleRepo->delete($id);
    }
}
