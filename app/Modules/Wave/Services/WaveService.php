<?php

namespace App\Modules\Wave\Services;

use App\Modules\Wave\Contracts\WaveRepositoryInterface;

class WaveService
{
    public function __construct(
        private readonly WaveRepositoryInterface $wave,
    ) {}

    // Add your business logic here.

    // Example:
    // public function findAll()
    // {
    //     return $this->wave->findAll();
    // }
}
