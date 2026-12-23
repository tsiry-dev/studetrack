<?php

namespace App\Modules\Category\Repositories;

use App\Modules\Category\Models\CategoryWave;
use App\Modules\Category\Contracts\CategoryWaveRepositoryInterface;
use App\Modules\Category\DTOs\CreateCategoryWaveDTO;
use Illuminate\Database\Eloquent\Collection;

class EloquentCategoryWaveRepository implements CategoryWaveRepositoryInterface
{
    public function findAll(): Collection
    {
        return CategoryWave::query()
            ->latest()
            ->get();
    }

    public function findById(int $id): ?CategoryWave
    {
        return CategoryWave::query()->find($id);
    }

    public function create(CreateCategoryWaveDTO $data): CategoryWave
    {
        return CategoryWave::query()->create($data->toArray());
    }

    public function update(int $id, CreateCategoryWaveDTO $data): CategoryWave
    {
        $model = CategoryWave::query()->findOrFail($id);

        $model->update($data->toArray());

        return $model->refresh();
    }

    public function delete(int $id): bool
    {
        $model = CategoryWave::query()->find($id);

        return $model ? (bool) $model->delete() : false;
    }

    public function deleteMultiple(array $ids): void
    {
        CategoryWave::whereIn('id', $ids)->delete();
    }
}
