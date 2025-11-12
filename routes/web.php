<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SpeakController;

Route::get('/', [SpeakController::class, 'index']);
Route::post('/speak', [SpeakController::class, 'speak']);