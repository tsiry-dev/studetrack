<?php

namespace App\Modules\Category\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Category\Models\CategoryWave;
use App\Modules\Category\Services\CategoryWaveService;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class DeleteCategoryWaveController extends Controller
{
    public function __invoke(int $id, CategoryWaveService $service)
    {
        Gate::authorize('delete', CategoryWave::class);
        $service->delete($id);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Category supprimée',
        ]);
    }
}
