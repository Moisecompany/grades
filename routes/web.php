<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\ActivityController;

Route::get('/', function () {
    return redirect()->route('subjects.index');
});

Route::resource('subjects', SubjectController::class);
// Rutas anidadas para las actividades
Route::resource('subjects.activities', ActivityController::class)->except(['index', 'show']);