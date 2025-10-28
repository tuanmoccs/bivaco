<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RewardController;
use App\Http\Controllers\ContentExtractorController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;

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
    return redirect()->route('rewards.index');
});
Route::prefix('rewards')->name('rewards.')->group(function () {
    Route::get('/', [RewardController::class, 'index'])->name('index');
    Route::get('/user/{userId}', [RewardController::class, 'userDetail'])->name('user-detail');
    Route::post('/calculate', [RewardController::class, 'calculate'])->name('calculate');
});

Route::prefix('extractor')->name('extractor.')->group(function () {
    Route::get('/', [ContentExtractorController::class, 'index'])->name('index');
    Route::post('/extract', [ContentExtractorController::class, 'extract'])->name('extract');
    Route::get('/show/{id}', [ContentExtractorController::class, 'show'])->name('show');
});

Route::prefix('users')->name('users.')->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('index');
    Route::get('/{id}', [UserController::class, 'show'])->name('show');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/statistics', [AdminController::class, 'statistics'])->name('statistics');
});
