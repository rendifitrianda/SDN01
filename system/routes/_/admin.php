<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\MapelController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\JadwalController;
use App\Http\Controllers\Admin\WaliMuridController;

Route::prefix('admin/pengguna')->controller(AdminController::class)->group(function () {
    Route::get('', 'index');
    Route::get('create', 'create');
    Route::post('store', 'store');
    Route::get('edit/{id}', 'edit');
    Route::post('update/{id}', 'update');
    Route::get('delete/{id}', 'delete');
});

Route::prefix('admin/siswa')->controller(SiswaController::class)->group(function () {
    Route::get('', 'index');
    Route::get('create', 'create');
    Route::post('store', 'store');
    Route::get('edit/{id}', 'edit');
    Route::post('update/{id}', 'update');
    Route::get('delete/{id}', 'delete');
});

Route::prefix('admin/guru')->controller(GuruController::class)->group(function () {
    Route::get('', 'index');
    Route::get('create', 'create');
    Route::post('store', 'store');
    Route::get('edit/{id}', 'edit');
    Route::post('update/{id}', 'update');
    Route::get('delete/{id}', 'delete');
});

Route::prefix('admin/kelas')->controller(KelasController::class)->group(function () {
    Route::get('', 'index');
    Route::get('create', 'create');
    Route::post('store', 'store');
    Route::get('edit/{id}', 'edit');
    Route::post('update/{id}', 'update');
    Route::get('delete/{id}', 'delete');
});

Route::prefix('admin/wali-murid')->controller(WaliMuridController::class)->group(function () {
    Route::get('', 'index');
    Route::get('create', 'create');
    Route::post('store', 'store');
    Route::get('edit/{id}', 'edit');
    Route::post('update/{id}', 'update');
    Route::get('delete/{id}', 'delete');
});

Route::prefix('admin/mapel')->controller(MapelController::class)->group(function () {
    Route::get('', 'index');
    Route::get('create', 'create');
    Route::post('store', 'store');
    Route::put('update/{id}', 'update');
    Route::get('delete/{id}', 'delete');
});

Route::prefix('admin/jadwal')->controller(JadwalController::class)->group(function () {
    Route::get('', 'index');
    Route::get('create', 'create');
    Route::post('store', 'store');
    Route::get('edit/{id}', 'edit');
    Route::post('update/{id}', 'update');
    Route::get('delete/{id}', 'delete');
});
