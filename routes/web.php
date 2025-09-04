<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');

});
Route::resource('siswas', App\Http\Controllers\SiswaController::class);
