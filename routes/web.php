<?php

use App\Http\Controllers\Controller;
use App\Http\Controllers\PaketController;
use Illuminate\Support\Facades\Route;
use Symfony\Component\Routing\Annotation\Route as AnnotationRoute;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/',[PaketController::class, 'index']);
Route::get('/index',[PaketController::class, 'index']);
Route::get('/tambah',[PaketController::class, 'tambah']);
Route::post('/index',[PaketController::class, 'index']);
Route::post('/tambah',[PaketController::class, 'hapus'])->name('/paket/hapus/{id}'); 
Route::post('/tambah',[PaketController::class, 'simpan'])->name('/paket/simpan/{id}'); 