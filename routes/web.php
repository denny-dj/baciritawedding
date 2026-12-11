<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Soft-hold tanggal: dibatasi 5 request / menit / IP agar tidak di-spam
Route::post('/inquiry', [HomeController::class, 'storeInquiry'])
    ->middleware('throttle:5,1')
    ->name('inquiry.store');
    require __DIR__ . '/invitations.php';
    require __DIR__.'/bacirita.php';
