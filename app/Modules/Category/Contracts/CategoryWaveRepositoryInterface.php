<?php

namespace App\Modules\Category\Contracts;

use App\Modules\Category\DTOs\CreateCategoryWaveDTO;
use App\Modules\Category\Models\CategoryWave;
use Illuminate\Database\Eloquent\Collection;

interface CategoryWaveRepositoryInterface
{
    public function findAll(): Collection;

    public function findById(int $id): ?CategoryWave;

    public function create(CreateCategoryWaveDTO $data): CategoryWave;

    public function update(int $id, CreateCategoryWaveDTO $data): CategoryWave;

    public function delete(int $id): bool;
    public function deleteMultiple(array $ids): void;
}
