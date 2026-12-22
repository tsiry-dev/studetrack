<?php

namespace App\Modules\Wave\Providers;

use Illuminate\Support\ServiceProvider;

class WaveServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public $bindings = [
        \App\Modules\Wave\Contracts\WaveRepositoryInterface::class
            => \App\Modules\Wave\Repositories\EloquentWaveRepository::class,
    ];

    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        //
    }
}
