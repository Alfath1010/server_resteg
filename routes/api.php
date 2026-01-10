<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PelangganController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PesananController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/get', [PelangganController::class, 'getAll']);
Route::get('/get/{id}', [PelangganController::class, 'getItem']);
Route::post('/create', [PelangganController::class, 'create']);
Route::post('/update/{id_pelanggan}', [PelangganController::class, 'update']);
Route::delete('/delete/{id_pelanggan}', [PelangganController::class, 'delete']);

Route::get('/menu/get', [MenuController::class, 'index']);
Route::get('/menu/get/{id_menu}', [MenuController::class, 'show']);
Route::post('/menu/create', [MenuController::class, 'store']);
Route::post('/menu/update/{id_menu}', [MenuController::class, 'update']);
Route::delete('/menu/delete/{id_menu}', [MenuController::class, 'destroy']);

// Pesanan endpoints
Route::get('/pesanan/get', [PesananController::class, 'getAll']);
Route::get('/pesanan/get/{id_pesanan}', [PesananController::class, 'getItem']);
Route::post('/pesanan/create', [PesananController::class, 'create']);
Route::post('/pesanan/{id_pesanan}/items', [PesananController::class, 'addItem']);
Route::get('/pesanan/{id_pesanan}/items', [PesananController::class, 'getItems']);
Route::put('/pesanan/{id_pesanan}/items/{id_detail}', [PesananController::class, 'updateItem']);
Route::delete('/pesanan/{id_pesanan}/items/{id_detail}', [PesananController::class, 'deleteItem']);
Route::put('/pesanan/{id_pesanan}/checkout', [PesananController::class, 'checkout']);

// Auth (staff) login/logout
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');