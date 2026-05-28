<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InstituteController;
use App\Http\Controllers\Admin\TrainingProgramController;


/*
|--------------------------------------------------------------------------
| Login Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {

    return redirect()->route('login');

});

Route::get('/login', [LoginController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.post');

Route::get('/captcha', [LoginController::class, 'generateCaptcha'])
    ->name('captcha');

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');


/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->prefix('admin')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');

            /*
    |--------------------------------------------------------------------------
    | Institute CRUD
    |--------------------------------------------------------------------------
    */

    Route::resource('institutes', InstituteController::class);


    /*
    |--------------------------------------------------------------------------
    | Training Program CRUD
    |--------------------------------------------------------------------------
    */

    Route::resource('training-programs', TrainingProgramController::class);

});