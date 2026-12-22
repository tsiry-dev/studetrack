<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class CounterController extends Controller
{
    public function index()
    {
        return Inertia::render('counter/index');
    }

    public function show()
    {
        return Inertia::render('counter/show');
    }
}
