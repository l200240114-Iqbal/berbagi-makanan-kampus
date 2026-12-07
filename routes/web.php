<?php

use App\Http\Controllers\MakananController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/makanan');
});

Route::resource('makanan', MakananController::class);