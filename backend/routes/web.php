<?php

use App\Http\Controllers\Admin\AlphabetController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\QuizController;
use App\Http\Controllers\Admin\VocabularyController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('quizzes', QuizController::class);
    Route::resource('vocabulary', VocabularyController::class);
    Route::resource('alphabet', AlphabetController::class);
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
});