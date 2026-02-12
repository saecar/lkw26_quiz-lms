<?php

use App\Http\Controllers\GuruController;
use App\Http\Controllers\SuperadminController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [App\Http\Controllers\LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [App\Http\Controllers\LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [App\Http\Controllers\LoginController::class, 'logout'])->name('logout');

Route::middleware(['role:superadmin', 'auth'])->group(function () {

    Route::get('/admin/dashbord', [SuperadminController::class, 'index'])->name('superadmin.index');
    Route::get('/admin/dashbord/create', [SuperadminController::class, 'create'])->name('superadmin.create');
    Route::post('/admin/dashbord', [SuperadminController::class, 'store'])->name('superadmin.store');
    Route::get('/admin/dashbord/{user}/edit', [SuperadminController::class, 'edit'])->name('superadmin.edit');
    Route::put('/admin/dashbord/{user}', [SuperadminController::class, 'update'])->name('superadmin.update');
    Route::delete('/admin/dashbord/{user}', [SuperadminController::class, 'destroy'])->name('superadmin.destroy');
    Route::get('/admin/dashbord/{user}', [SuperadminController::class, 'show'])->name('superadmin.show');
});

Route::middleware(['role:guru', 'auth'])->group(function () {

    Route::get('/dashbord', [GuruController::class, 'index'])->name('quiz.dashboard');
    Route::get('/dashbord/create', [GuruController::class, 'create'])->name('quiz.create');
    Route::post('/dashbord', [GuruController::class, 'storequizzes'])->name('quiz.store');
    Route::get('/dashbord/{guru}/edit', [GuruController::class, 'edit'])->name('quiz.edit');
    Route::put('/dashbord/{guru}', [GuruController::class, 'updatequizzes'])->name('quiz.update');
    Route::get('/dashbord/{guru}', [GuruController::class, 'show'])->name('quiz.show');
    Route::delete('/dashbord/{guru}', [GuruController::class, 'destroyquizzes'])->name('quiz.destroy');

    Route::get('/dashbord/{quiz}/questions', [GuruController::class, 'indexquestions'])->name('question.index');
    Route::get('/dashbord/{quiz}/questions/create', [GuruController::class, 'createquestions'])->name('question.create');
    Route::post('/dashbord/{quiz}/questions', [GuruController::class, 'storequestions'])->name('question.store');
    Route::get('/dashbord/{quiz}/questions/{question}/edit', [GuruController::class, 'editquestions'])->name('question.edit');
    Route::put('/dashbord/{quiz}/questions/{question}', [GuruController::class, 'updatequestions'])->name('question.update');
    Route::get('/dashbord/{quiz}/questions/{question}', [GuruController::class, 'showquestions'])->name('question.show');
    Route::delete('/dashbord/{quiz}/questions/{question}', [GuruController::class, 'destroyquestions'])->name('question.destroy'); 
});