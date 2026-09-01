<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AssetController;
Route::get('/', function () {
    return view('welcome');
});


Route::get('/lokasi',[LokasiController::class,'index'])->name('lokasi.index'); //menampilkan data lokasi
Route::get('/lokasi/create',[LokasiController::class,'create'])->name('lokasi.create'); // menampilkan form create lokasi
Route::post('/lokasi',[LokasiController::class,'store'])->name('lokasi.store'); // menyimpan data lokasi
Route::get('/lokasi/{id}/edit',[LokasiController::class,'edit'])->name('lokasi.edit'); // menampilkan form edit lokasi
Route::put('/lokasi/{id}',[LokasiController::class,'update'])->name('lokasi.update'); // menyimpan data lokasi yang di edit 
Route::delete('lokasi/{id}',[LokasiController::class,'destroy'])->name('lokasi.destroy'); // menghapus data lokasi

Route::get('/kategori', [CategoryController::class, 'index'])->name('kategori.index');
Route::get('/kategori/create', [CategoryController::class, 'create'])->name('kategori.create');
Route::post('/kategori', [CategoryController::class, 'store'])->name('kategori.store');
Route::get('/kategori/{id}/edit', [CategoryController::class, 'edit'])->name('kategori.edit');
Route::put('/kategori/{id}', [CategoryController::class, 'update'])->name('kategori.update');
Route::delete('/kategori/{id}', [CategoryController::class, 'destroy'])->name('kategori.destroy');

Route::get('/asset', [AssetController::class, 'index'])->name('assets.index');
Route::get('/asset/create', [AssetController::class, 'create'])->name('assets.create');
Route::post('/asset', [AssetController::class, 'store'])->name('assets.store');
Route::get('/asset/{id}', [AssetController::class, 'show'])->name('assets.show');
Route::get('/asset/{id}/edit', [AssetController::class, 'edit'])->name('assets.edit');
Route::put('/asset/{id}', [AssetController::class, 'update'])->name('assets.update');
Route::delete('/asset/{id}', [AssetController::class, 'destroy'])->name('assets.destroy');