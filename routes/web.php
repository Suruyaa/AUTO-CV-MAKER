<?php

use App\Http\Controllers\CvController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CvController::class, 'index'])->name('cv.builder');
Route::get('/cv/sample', [CvController::class, 'sample'])->name('cv.sample');
Route::post('/cv/export-pdf', [CvController::class, 'exportPdf'])->name('cv.export-pdf');
