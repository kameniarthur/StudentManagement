<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\StudentsController;

Route::controller(StudentsController::class)->group(function () {
    //Route::get('students', 'index');
    Route::get('students', 'withData');
});
// Route::inertia('students', 'Students/index');
/* Route::inertia('students', 'Students/index',[
    'abc' => 'def',
    'bb' => 'cc'
]); */

/* Route::get('students/{name}/{last_name}', function ($name, $last_name) {
    return Inertia::render('Students/index', [
        'name' => $name,
        'last_name' => $last_name
    ]);
});

Route::fallback(function () {
    return Inertia::render('Errors/NotFound');
}); */