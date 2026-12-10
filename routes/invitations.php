<?php

/*
|--------------------------------------------------------------------------
| Rute Undangan Digital Bacirita Wedding
|--------------------------------------------------------------------------
| Daftarkan file ini di routes/web.php dengan SATU baris berikut
| (letakkan SEBELUM rute catch-all seperti Route::get('/{slug}', ...) jika ada):
|
|     require __DIR__ . '/invitations.php';
|
*/

use App\Http\Controllers\InvitationController;
use Illuminate\Support\Facades\Route;

Route::get('/u/{slug}', [InvitationController::class, 'show'])
    ->where('slug', '[A-Za-z0-9\-]+')
    ->name('invitations.show');

Route::post('/u/{slug}/rsvp', [InvitationController::class, 'storeRsvp'])
    ->where('slug', '[A-Za-z0-9\-]+')
    ->middleware('throttle:10,1') // maks. 10 kiriman / menit / IP
    ->name('invitations.rsvp');
