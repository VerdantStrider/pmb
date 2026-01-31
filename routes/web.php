<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ExamController;


// ini gk tau dah apaan
Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/admin', function(){
    return view('admin.dashboard');
})->middleware('role:admin')->name('admin.index');

// Auth Route

Route::controller(AuthController::class)->group(function () {
    Route::get('/register', 'indexRegister')->name('register');

    Route::post('/register', 'register')->name('register.post');

    Route::get('/login', 'indexLogin')->name('login');

    Route::post('/login', 'login')->name('login.post');

    Route::get('/logout', 'logout')->name('logout');
});

Route::controller(ExamController::class)->middleware('auth')->group(function(){
    Route::get('/Exam', 'index')->name('exam.index');
    Route::post('/Exam/Create', 'create')->('exam.create')
});
