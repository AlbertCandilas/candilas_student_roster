<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StudentController::class, 'index'])->name('students.index');
Route::post('/', [StudentController::class, 'store'])->name('students.store');
Route::get('/edit/{student}', [StudentController::class, 'edit'])->name('students.edit');
Route::put('/update/{student}', [StudentController::class, 'update'])->name('students.update');
Route::delete('/delete/{student}', [StudentController::class, 'destroy'])->name('students.destroy');