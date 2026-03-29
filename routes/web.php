<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;

Route::get('/', [LandingController::class, 'index']);
Route::get('/gracias', [LandingController::class, 'thanks'])->name('landing.thanks');
Route::post('/submit', [LandingController::class, 'submit'])->name('landing.submit');
