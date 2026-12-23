<?php

namespace App\Modules\Category\Policies;

use App\Models\User;
use App\Modules\Category\Models\CategoryWave;

class CategoryWavePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'formateur']);
    }

    public function view(User $user, CategoryWave $model): bool
    {
         return $user->hasRole('admin');
    }

    public function create(User $user): bool
    {
         return $user->hasRole('admin');
    }

    public function update(User $user): bool
    {
         return $user->hasRole('admin');
    }

    public function delete(User $user): bool
    {
        return $user->hasRole('admin');
        
    }

    public function restore(User $user, CategoryWave $model): bool
    {
        return false;
    }

    public function forceDelete(User $user, CategoryWave $model): bool
    {
        return false;
    }
}
