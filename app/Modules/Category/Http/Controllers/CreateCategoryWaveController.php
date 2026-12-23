<?php

namespace App\Modules\Category\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Category\DTOs\CreateCategoryWaveDTO;
use App\Modules\Category\Http\Requests\CreateCategoryWaveRequest;
use App\Modules\Category\Models\CategoryWave;
use App\Modules\Category\Services\CategoryWaveService;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class CreateCategoryWaveController extends Controller
{
    public function __invoke(CreateCategoryWaveRequest $request,CategoryWaveService $service)
    {
         Gate::authorize('create', CategoryWave::class);
         $data = CreateCategoryWaveDTO::fromArray($request->validated());
         $service->create($data);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Category ajouté',
        ]);
    }
}
