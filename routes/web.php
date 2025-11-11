<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CareerController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Aquí se registran todas las rutas web de tu aplicación.
| Estas rutas son cargadas por el RouteServiceProvider dentro del grupo
| que contiene el middleware "web".
|
*/

// Ruta raíz → redirige al listado de estudiantes
Route::get('/', function () {
    return redirect()->route('students.index');
});

// CRUD de Estudiantes
Route::resource('students', StudentController::class)->except(['show']);

// CRUD de Carreras
Route::resource('careers', CareerController::class)->except(['show']);
