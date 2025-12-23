<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SPKController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\AlternatifController;
use App\Http\Controllers\NilaiController;

Route::get('/', [SPKController::class, 'hasil']); 
Route::get('/hasil', [SPKController::class, 'hasil'])->name('hasil');
Route::resource('kriteria', KriteriaController::class);
Route::resource('alternatif', AlternatifController::class);
Route::resource('nilai', NilaiController::class)->except(['show','edit','update']);
Route::get('nilai/{alternatif}/edit', [NilaiController::class, 'edit'])
    ->name('nilai.edit');

Route::put('nilai/{alternatif}', [NilaiController::class, 'update'])
    ->name('nilai.update');


Route::get('/spk/saw', [SPKController::class, 'index'])
    ->name('spk.saw');

