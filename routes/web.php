<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EcoVRController;

Route::get('/', [EcoVRController::class, 'home'])->name('home');
Route::get('/dashboard', [EcoVRController::class, 'dashboard'])->name('dashboard');
Route::get('/map', [EcoVRController::class, 'map'])->name('map');
Route::get('/vr', [EcoVRController::class, 'vr'])->name('vr');
Route::get('/ranger', [EcoVRController::class, 'ranger'])->name('ranger');
Route::get('/about', [EcoVRController::class, 'about'])->name('about');

// API endpoint untuk Ranger AI (Groq)
Route::post('/api/ranger', [EcoVRController::class, 'rangerChat'])->name('ranger.chat');