<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AllergyCheckController;

Route::get('/', [AllergyCheckController::class, 'index'])->name('home');
Route::resource('checks', AllergyCheckController::class);