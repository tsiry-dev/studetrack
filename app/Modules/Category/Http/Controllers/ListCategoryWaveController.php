<?php

namespace App\Modules\Category\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Category\Http\Resources\CategoryWaveResource;
use App\Modules\Category\Models\CategoryWave;
use App\Modules\Category\Services\CategoryWaveService;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

final class ListCategoryWaveController extends Controller
{
   public function __invoke(CategoryWaveService $service)
   {
       Gate::authorize('viewAny', CategoryWave::class);
       $categories = $service->findAll();
       return Inertia::render('categories/category-wave', [
           'categories' => CategoryWaveResource::collection($categories)
       ]);
   }
}
