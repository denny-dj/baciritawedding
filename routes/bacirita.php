<?php

/*
|--------------------------------------------------------------------------
| Rute tambahan Bacirita Wedding (revisi 12 fitur)
|--------------------------------------------------------------------------
| Daftarkan di routes/web.php dengan SATU baris (sebelum rute catch-all jika ada):
|
|     require __DIR__ . '/bacirita.php';
|
*/

use App\Http\Controllers\BookingController;
use Illuminate\Support\Facades\Route;

Route::get('/booking/availability', [BookingController::class, 'availability'])
    ->middleware('throttle:60,1')
    ->name('booking.availability');

Route::post('/booking/soft-hold', [BookingController::class, 'softHold'])
    ->middleware('throttle:6,1') // maks. 6 kiriman / menit / IP
    ->name('booking.soft-hold');
