<?php

namespace App\Modules\Category\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Category\DTOs\CreateCategoryWaveDTO;
use App\Modules\Category\Http\Requests\UpdateCategoryWaveRequest;
use App\Modules\Category\Models\CategoryWave;
use App\Modules\Category\Services\CategoryWaveService;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class UpdateCategoryWaveController extends Controller
{
    public function __invoke(int $id, UpdateCategoryWaveRequest $request,CategoryWaveService $service)
    {
         Gate::authorize('update', CategoryWave::class);
         $data = CreateCategoryWaveDTO::fromArray($request->validated());
         $service->update($id, $data);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Category modifié!',
        ]);
    }
}
