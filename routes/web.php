<?php

use App\Http\Controllers\MadkaraController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MadkaraController::class, 'index'])->name('madkara.index');
Route::post('/report', [MadkaraController::class, 'storeReport'])->name('madkara.report.store');
Route::patch('/report/{id}/resolve', [MadkaraController::class, 'resolveReport'])->name('madkara.report.resolve');