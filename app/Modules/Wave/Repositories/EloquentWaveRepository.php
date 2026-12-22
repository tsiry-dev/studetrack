<?php

namespace App\Modules\Wave\Repositories;

use App\Modules\Wave\Models\Wave;
use App\Modules\Wave\Contracts\WaveRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class EloquentWaveRepository implements WaveRepositoryInterface
{
    public function findAll(): Collection
    {
        return Wave::query()
            ->latest()
            ->get();
    }

    public function findById(int $id): ?Wave
    {
        return Wave::query()->find($id);
    }

    public function create(array $data): Wave
    {
        return Wave::query()->create($data);
    }

    public function update(int $id, array $data): Wave
    {
        $model = Wave::query()->findOrFail($id);

        $model->update($data);

        return $model->refresh();
    }

    public function delete(int $id): bool
    {
        $model = Wave::query()->find($id);

        return $model ? (bool) $model->delete() : false;
    }
}
