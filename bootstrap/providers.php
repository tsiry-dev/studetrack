<?php

use App\Providers\AppServiceProvider;
use App\Providers\FortifyServiceProvider;

return [
    \App\Modules\Category\Providers\CategoryServiceProvider::class,
    AppServiceProvider::class,
    FortifyServiceProvider::class,

    \App\Modules\Wave\Providers\WaveServiceProvider::class,];
