<?php

use App\Http\Controllers\PatientController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('patients.index'));
Route::resource('patients', PatientController::class)->except(['show']);