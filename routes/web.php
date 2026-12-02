<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VacatureController;
use App\Http\Controllers\BrancheController;
use App\Http\Controllers\BedrijvenController;

Route::get('/', function () {
    return redirect()->route('vacatures.index');
});

Route::resource('vacatures', VacatureController::class);

Route::get('/vacatures', [VacatureController::class, 'index'])->name('vacatures.index');
Route::get('/vacatures/{vacature}', [VacatureController::class, 'show'])->name('vacatures.show');

Route::get('/branches', [BrancheController::class, 'index'])->name('branches.index');
Route::get('/branches/{branche}', [BrancheController::class, 'show'])->name('branches.show');

Route::get('/bedrijven', [BedrijvenController::class, 'index'])->name('bedrijven.index');
Route::get('/bedrijven/{bedrijf}', [BedrijvenController::class, 'show'])->name('bedrijven.show');