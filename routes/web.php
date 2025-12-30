<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\landingPageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ResponseController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

    Route::get('/', [LandingPageController::class, 'index'])->name('dashboard');

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'loginAuth'])->name('login.form');


// Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
// Route::post('/register', [AuthController::class, 'register.proses']);

Route::middleware(['isLogin'])->group(function () {
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('isGuest')->group(function () {
        Route::prefix('/report')->name('report.')->group(function() {
            Route::get('/report', [ReportController::class, 'index'])->name('article');
            Route::get('/create', [ReportController::class, 'create'])->name('create');
            Route::post('/store', [ReportController::class, 'store'])->name('store')->middleware('auth');
            Route::post('/comments/{id}', [ReportController::class, 'storeComment'])->name('storeComment');
            Route::get('/show/{id}', [ReportController::class, 'show'])->name('show');
            Route::post('/report/{report}/vote', [ReportController::class, 'vote'])->name('vote');
            Route::get('/report//me', [ReportController::class, 'myReport'])->name('myReport');
            Route::delete('/delete/{id}', [ReportController::class, 'destroy'])->name('destroy');
        });
    });

    Route::middleware('isStaff')->group(function () {
        Route::prefix('/responses')->name('responses.')->group(function () {
            Route::get('/responses', [ResponseController::class, 'index'])->name('index');
            Route::get('/show/{id}', [ResponseController::class, 'show'])->name('show');
        });
    });

    Route::middleware('isHeadStaff')->group(function () {
        Route::prefix('/headstaff')->name('staff.')->group(function() {
            Route::get('/data', [UserController::class, 'index'])->name('index');
            Route::get('/data/create', [UserController::class, 'create'])->name('create');
            Route::post('/data/store', [UserController::class, 'store'])->name('store');
            Route::delete('/{user}/delete', [UserController::class, 'destroy'])->name('destroy');
            Route::post('/{user}/reset-password', [UserController::class, 'resetPassword'])->name('resetPassword');
        });
    });

});










