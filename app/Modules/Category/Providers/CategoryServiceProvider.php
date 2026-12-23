<?php

namespace App\Modules\Category\Providers;

use Illuminate\Support\Facades\Gate;

use Illuminate\Support\ServiceProvider;

class CategoryServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public $bindings = [
        \App\Modules\Category\Contracts\CategoryWaveRepositoryInterface::class
            => \App\Modules\Category\Repositories\EloquentCategoryWaveRepository::class,
    ];

    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(\App\Modules\Category\Models\CategoryWave::class, \App\Modules\Category\Policies\CategoryWavePolicy::class);
        //
    }
}
