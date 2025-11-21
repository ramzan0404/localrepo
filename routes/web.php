<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CrudController;


Route::get('/', function () {
    return view('welcome');
});

//*************CRUD ROUTS************

// List all Students 
Route::get('/students', [CrudController::class, 'index'])->name('students.index');

// Show create form
Route::get('/students/create', [CrudController::class, 'create'])->name('students.create');

// Store new student
Route::post('/students', [CrudController::class, 'store'])->name('students.store');

// Show edit form
Route::get('/students/{student}/edit', [CrudController::class, 'edit'])->name('students.edit');

// Update student
Route::put('/students/{student}', [CrudController::class, 'update'])->name('students.update');

// Delete student
Route::delete('/students/{student}', [CrudController::class, 'destroy'])->name('students.destroy');



