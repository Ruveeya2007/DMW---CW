<?php

use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

// 1. Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// 2. Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// 3. Protected Routes (Must be logged in to see these)
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/students', function () {
        return view('students');
    })->name('students.index');

    Route::get('/batches', function () {
        return view('batches');
    })->name('batches.index');

    Route::get('/exams', function () {
        return view('exams');
    })->name('exams.index');

    Route::get('/lecturers', function () {
        return view('lecturers');
    })->name('lecturers.index');

    Route::get('/courses', function () {
        return view('courses');
    })->name('courses.index');

});
