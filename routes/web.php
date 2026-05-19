<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\NilaiSiswaController;

Route::get('/', fn() => redirect()->route('jurusans.index'));

Route::resource('jurusans',     JurusanController::class)->except(['show']);
Route::resource('kelas',        KelasController::class)->except(['show']);
Route::resource('gurus',        GuruController::class)->except(['show']);
Route::resource('siswas',       SiswaController::class);
Route::resource('nilai-siswas', NilaiSiswaController::class)->except(['show']);