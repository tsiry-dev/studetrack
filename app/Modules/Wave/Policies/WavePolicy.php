<?php

namespace App\Modules\Wave\Policies;

use App\Models\User;
use App\Modules\Wave\Models\Wave;

class WavePolicy
{
    public function viewAny(User $user): bool
    {
        return false;
    }

    public function view(User $user, Wave $model): bool
    {
        return false;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Wave $model): bool
    {
        return false;
    }

    public function delete(User $user, Wave $model): bool
    {
        return false;
    }

    public function restore(User $user, Wave $model): bool
    {
        return false;
    }

    public function forceDelete(User $user, Wave $model): bool
    {
        return false;
    }
}
