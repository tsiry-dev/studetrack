<?php

use App\Modules\Category\Http\Controllers\BuilkDeleteCategoryWaveController;
use App\Modules\Category\Http\Controllers\CreateCategoryWaveController;
use App\Modules\Category\Http\Controllers\DeleteCategoryWaveController;
use App\Modules\Category\Http\Controllers\ListCategoryWaveController;
use App\Modules\Category\Http\Controllers\UpdateCategoryWaveController;
use Illuminate\Support\Facades\Route;

Route::prefix('/categories')
      ->as('categories.')
    //   ->middleware('auth')
      ->group(function() {
     
     Route::get('', ListCategoryWaveController::class)->name('index');
     Route::post('', CreateCategoryWaveController::class)->name('store');
     Route::put('/{id}', UpdateCategoryWaveController::class)->name('update');
     Route::delete('/{id}', DeleteCategoryWaveController::class)->name('delete');
     Route::delete('/categories/bulk-delete', BuilkDeleteCategoryWaveController::class)
               ->name('bulk-delete');



});