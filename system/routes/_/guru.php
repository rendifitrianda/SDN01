<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Guru\GuruController;

Route::prefix('guru')->controller(GuruController::class)->group(function(){
    Route::get('index', 'index');
    Route::get('create', 'create');
});

