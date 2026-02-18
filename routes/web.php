<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MatakuliahController;

Route::get('/', function () {
    return view('welcome');
});
//tampilan mhs dan mtkuliah
Route::resource('mahasiswa', MahasiswaController::class);
Route::resource('matakuliah', MatakuliahController::class);

//tampilan krs mhs
Route::get('mahasiswa/{mahasiswa}/krs', [MahasiswaController::class, 'show'])->name('mahasiswa.krs');
Route::post('mahasiswa/{mahasiswa}/krs', [MahasiswaController::class, 'pilihMatakuliah'])->name('mahasiswa.pilihMK');
Route::delete('mahasiswa/{mahasiswa}/krs/{matakuliah_id}', [MahasiswaController::class, 'hapusMK'])->name('mahasiswa.hapusMK');
