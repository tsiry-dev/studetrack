<?php

namespace App\Modules\Category\Services;

use App\Modules\Category\Contracts\CategoryWaveRepositoryInterface;
use App\Modules\Category\DTOs\CreateCategoryWaveDTO;

class CategoryWaveService
{
    public function __construct(
        private readonly CategoryWaveRepositoryInterface $categoryWave,
    ) {}

    public function findAll()
    {
        return $this->categoryWave->findAll();
    }

    public function findById(int $id)
    {
        return $this->categoryWave->findById($id);
    }

    public function create(CreateCategoryWaveDTO $data)
    {
        return $this->categoryWave->create($data);
    }

    public function update(int $id, CreateCategoryWaveDTO $data)
    {
        return $this->categoryWave->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->categoryWave->delete($id);
    }

    public function deleteMultiple(array $ids): void
    {
        $this->categoryWave->deleteMultiple($ids);
    }
}
