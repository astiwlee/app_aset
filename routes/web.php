<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LokasiController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/lokasi',[LokasiController::class,'index'])->name('lokasi.index'); //menampilkan data lokasi
Route::get('/lokasi/create',[LokasiController::class,'create'])->name('lokasi.create'); // menampilkan form create lokasi
Route::post('/lokasi',[LokasiController::class,'store'])->name('lokasi.store'); // menyimpan data lokasi
Route::get('/lokasi/{id}/edit',[LokasiController::class,'edit'])->name('lokasi.edit'); // menampilkan form edit lokasi
Route::put('/lokasi/{id}',[LokasiController::class,'update'])->name('lokasi.update'); // menyimpan data lokasi yang di edit 
Route::delete('lokasi/{id}',[LokasiController::class,'destroy'])->name('lokasi.destroy'); // menghapus data lokasi
