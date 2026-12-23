<?php

namespace App\Modules\Category\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Category\Http\Requests\BulkDeleteCategoryRequest;
use App\Modules\Category\Models\CategoryWave;
use App\Modules\Category\Services\CategoryWaveService;
use Dom\CharacterData;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class BuilkDeleteCategoryWaveController extends Controller
{
    public function __invoke(BulkDeleteCategoryRequest $request, CategoryWaveService $service)
    {

        Gate::authorize('delete', CategoryWave::class);
        $service->deleteMultiple( $request->validated('ids')); 

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Suppression avec success!!',
        ]);
    }
}
