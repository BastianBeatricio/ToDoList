<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoController;

Route::get('/', [TodoController::class, 'dashboard']);
Route::get('/utama', [TodoController::class, 'dashboard'])->name('dashboard');
Route::get('/tugas', [TodoController::class, 'tugas'])->name('tugas');
Route::get('/jam-kerja', [TodoController::class, 'jamKerja'])->name('jam.kerja');

// Modul To-Do Actions
Route::post('/tugas/store', [TodoController::class, 'storeTugas'])->name('todo.store');
Route::patch('/tugas/update/{id}', [TodoController::class, 'updateTugas'])->name('todo.update');
Route::delete('/tugas/destroy/{id}', [TodoController::class, 'destroyTugas'])->name('todo.destroy');

// Modul Jam Kerja Actions
Route::post('/jam-minus', [TodoController::class, 'storeMinus'])->name('jam.minus');
Route::post('/jam-plus', [TodoController::class, 'storePlus'])->name('jam.plus');
Route::delete('/jam-minus/{id}', [TodoController::class, 'destroyMinus'])->name('jam.minus.destroy');
Route::delete('/jam-plus/{id}', [TodoController::class, 'destroyPlus'])->name('jam.plus.destroy');

// Modul Papan Pesan / Kontak Actions (BAGIAN YANG DIUBAH)
Route::get('/kontak', [TodoController::class, 'kontak'])->name('kontak');
Route::post('/kontak/store', [TodoController::class, 'storeKontak'])->name('kontak.store');
Route::patch('/kontak/update/{id}', [TodoController::class, 'updateKontak'])->name('kontak.update');
Route::delete('/kontak/destroy/{id}', [TodoController::class, 'destroyKontak'])->name('kontak.destroy');