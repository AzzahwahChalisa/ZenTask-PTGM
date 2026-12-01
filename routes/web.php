<?php

use App\Http\Controllers\BoardController;
use App\Http\Controllers\KartuController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', fn () => redirect()->route('boards.index'))
    ->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('boards', BoardController::class)->only(['index', 'store', 'show', 'destroy']);
    Route::post('boards/{board}/kartu', [KartuController::class, 'store'])->name('kartu.store');
    Route::patch('kartu/{kartu}', [KartuController::class, 'update'])->name('kartu.update');
    Route::delete('kartu/{kartu}', [KartuController::class, 'destroy'])->name('kartu.destroy');
});

require __DIR__.'/auth.php';