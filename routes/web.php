<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\Meeting\MeetingController;
use App\Http\Controllers\Mom\MomController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Master\MasterController;
use App\Http\Controllers\ImportController\MasterImportController;
use Illuminate\Support\Facades\Route;


// Login
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::get('/captcha', [LoginController::class, 'generateCaptcha'])->name('captcha');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


/*-------------Protected Routes-------------*/
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/welcome', [DashboardController::class, 'welcome'])->name('welcome');

    //Schedule Meeting Routes
    Route::get('/meetings', [MeetingController::class, 'index'])->name('meetings.index'); // List
    Route::get('/meetings/create', [MeetingController::class, 'create'])->name('meetings.create'); // Create form
    Route::post('/meetings', [MeetingController::class, 'store'])->name('meetings.store'); // Save
    //Route::get('/meetings/ajax', [MeetingController::class, 'ajaxMeetings'])->name('meetings.ajax'); // AJAX must come before {id}
    Route::get('/meetings/{id}/edit', [MeetingController::class, 'edit'])->name('meetings.edit'); // Edit form
    Route::put('/meetings/{id}', [MeetingController::class, 'update'])->name('meetings.update'); // Update
    Route::get('/meetings/{id}', [MeetingController::class, 'show'])
    ->name('meetings.show'); // View Meetings
    Route::delete('/meetings/{id}', [MeetingController::class, 'destroy'])->name('meetings.destroy'); // Delete

    Route::get('/meetings/{id}/pdf', [MeetingController::class, 'generatePdf'])->name('meetings.pdf'); // Generate PDF


    // MOM Routes
    Route::get('/mom', [MomController::class, 'index'])->name('mom.index');
    Route::post('/mom/load-section', [MomController::class, 'loadSection'])
    ->name('mom.loadSection');
    Route::post('/mom/select-meeting', [MomController::class, 'selectMeeting'])->name('mom.selectMeeting');
    Route::post('/mom/save', [MomController::class, 'saveMom'])->name('mom.save');
    Route::post('/mom/update', [MomController::class, 'updateMom'])->name('mom.update');

});
