<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CrudController;
use App\Http\Controllers\AuthController;


Route::get('/', function () {
    return view('welcome');
});

//Auth Login and Register
//**Register***
Route::get('/register', [AuthController::class, 'register'])->name("register");
Route::post('/register', [AuthController::class, 'registerPost'])->name("register.post");
Route::get('/dashboard', [AuthController::class, 'dashboard'])->name("dashboard");
Route::get('/logout', [AuthController::class, 'logout'])->name("logout");

//**login***
Route::get('/login', [AuthController::class, 'login'])->name("login");
Route::post('/login', [AuthController::class, 'loginPost'])->name("login.post");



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



