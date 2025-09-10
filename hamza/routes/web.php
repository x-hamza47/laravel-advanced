<?php

use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\ValidUser;
use Illuminate\Support\Facades\Route;

// Info: Middleware Group Routing
// Route::middleware(['IsUserValid',TestUser::class])->group(function(){
//     Route::get('/dashboard', [UserController::class, 'dashboardPage'])->name('dashboard');
//     Route::get('/dummy', [UserController::class, 'dummypage'])
//      ->name('dummy1')->withoutMiddleware([TestUser::class]); // ? Without Middleware
// });

// Note: Group Middleware
// Route::middleware(['ok-user'])->group(function(){
//     Route::get('/dashboard', [UserController::class, 'dashboardPage'])->name('dashboard');
// });

// Hack: Authentication Routes Start
Route::get('/dashboard', [UserController::class, 'dashboardPage'])
    ->name('dashboard')
    // ->middleware('IsUserValid:admin');
    // ->middleware(ValidUser::class); // * Use this if alias is not define
    ->middleware(['auth','IsUserValid:admin']); // Hack: Built-in Middleware

Route::view('/guest-user','user')->name('user'); // Note: For Guest User

Route::view('/','auth.login')->name('login');
Route::post('/login',[UserController::class, 'login'])->name('user.login');

Route::view('/register','auth.register');
Route::post('/register-save',[UserController::class, 'register'])->name('register.save');

Route::get('logout', [UserController::class, 'logout'])->name('auth.logout');

// ! Authentication Ends

// Info: Resource Routes for Observers

Route::resource('user',UserController::class);
Route::resource('post',PostController::class);

// Info: Resource Controller for Employees

Route::resource('employee', EmployeeController::class)->middleware(['auth', 'IsUserValid:admin']);


