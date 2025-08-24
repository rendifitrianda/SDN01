<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\KontakController;

Route::get('/', function () {
    return view('welcome');
});


include('_/admin.php');
include('_/guru.php');

Route::get('muara-pawan', function () {
    return view('components.landing');
});

Route::prefix('muara-pawan')->controller(KontakController::class)->group(function () {
    Route::get('', 'index');
    Route::post('', 'store');
});
