<?php

use App\Http\Controllers\Api\SamsatApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('samsat')
    ->middleware(['samsat.api', 'throttle:60,1'])
    ->group(function () {
        // Berita Kantor Induk (model Berita)
        Route::get('/berita-induk', [SamsatApiController::class, 'beritaIndukIndex']);
        Route::get('/berita-induk/{id}', [SamsatApiController::class, 'beritaIndukShow']);

        // Berita Samsat (parameter kantor_id)
        Route::get('/berita', [SamsatApiController::class, 'beritaIndex']);
        Route::get('/berita/{id}', [SamsatApiController::class, 'beritaShow']);
        Route::post('/berita', [SamsatApiController::class, 'beritaStore']);
        Route::put('/berita/{id}', [SamsatApiController::class, 'beritaUpdate']);
        Route::delete('/berita/{id}', [SamsatApiController::class, 'beritaDestroy']);

        // FAQ Kategori (tanpa parameter) & FAQ
        Route::get('/faq-kategori', [SamsatApiController::class, 'faqKategoriIndex']);
        Route::get('/faq', [SamsatApiController::class, 'faqIndex']);

        // Layanan & Komponen Layanan
        Route::get('/layanan', [SamsatApiController::class, 'layananIndex']);
        Route::get('/layanan/{id}', [SamsatApiController::class, 'layananShow']);
    });
