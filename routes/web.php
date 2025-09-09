<?php

use Illuminate\Support\Facades\Route;
 


use App\Http\Controllers\PatientController;
use App\Http\Controllers\VisitController;



// Main Page Route
// Route::get('/', [Analytics::class, 'index'])->name('dashboard-analytics');
 


Route::get('/', [PatientController::class, 'index'])->name('patient.list-patient');
Route::get('/patient/form', [PatientController::class, 'create'])->name('patient.create');
Route::post('/patient/tambah', [PatientController::class, 'store'])->name('patient.store');

Route::get('/patient/{id}/edit', [PatientController::class, 'edit'])->name('patient.edit');
Route::put('/patient/{id}', [PatientController::class, 'update'])->name('patient.update');
Route::delete('/patient/{id}', [PatientController::class, 'destroy'])->name('patient.destroy');



// Route::get('/visit/list', [PatientController::class, 'index'])->name('visit.list');
// Route::get('/visit/form', [VisitController::class, 'create'])->name('visit.create');
// Route::post('/visit/store', [VisitController::class, 'store'])->name('visit.store');

Route::prefix('visit')->group(function () {
    Route::get('/kunjungan', [VisitController::class, 'index'])->name('visit.index');
    Route::get('/create', [VisitController::class, 'create'])->name('visit.create');
    Route::post('/', [VisitController::class, 'store'])->name('visit.store');
    Route::get('/{id}/edit', [VisitController::class, 'edit'])->name('visit.edit');
     Route::put('/{id}', [VisitController::class, 'update'])->name('visit.update'); 
    Route::delete('/{id}', [VisitController::class, 'destroy'])->name('visit.destroy');
});

 
 












 