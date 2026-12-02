<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VacatureController;

Route::get('/', function () {
    return redirect()->route('vacatures.index');
});

Route::get('/vacatures', [VacatureController::class, 'index'])->name('vacatures.index');
Route::get('/vacatures/{vacature}', [VacatureController::class, 'show'])->name('vacatures.show');
