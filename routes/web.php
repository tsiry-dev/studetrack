<?php

use App\Http\Controllers\CounterController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});

Route::get('/counter', [CounterController::class, 'index'])->name('counter.index');
Route::get('/counter/show', [CounterController::class, 'show'])->name('counter.show');

require __DIR__.'/category.php';
require __DIR__.'/settings.php';
