<?php

namespace App\Modules\Wave\Contracts;

use App\Modules\Wave\Models\Wave;
use Illuminate\Database\Eloquent\Collection;

interface WaveRepositoryInterface
{
    public function findAll(): Collection;

    public function findById(int $id): ?Wave;

    public function create(array $data): Wave;

    public function update(int $id, array $data): Wave;

    public function delete(int $id): bool;
}
