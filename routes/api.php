<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\FestivalController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\TicketCategoryController;
use App\Http\Controllers\Api\ETicketController;

// AUTHENTICATION
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// FESTIVAL
Route::apiResource('festivals', FestivalController::class);

// KATEGORI TIKET PUBLIC
Route::get('/ticket-categories', [TicketCategoryController::class, 'index']);
Route::get('/ticket-categories/{id}', [TicketCategoryController::class, 'show']);

// ROUTE YANG MEMERLUKAN LOGIN
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    // KATEGORI TIKET
    Route::post('/ticket-categories', [TicketCategoryController::class, 'store']);
    Route::put('/ticket-categories/{id}', [TicketCategoryController::class, 'update']);
    Route::delete('/ticket-categories/{id}', [TicketCategoryController::class, 'destroy']);

    // BOOKING
    Route::get('/bookings', [BookingController::class, 'index']);
    Route::post('/bookings', [BookingController::class, 'store']);
    Route::get('/bookings/{id}', [BookingController::class, 'show']);
    Route::delete('/bookings/{id}', [BookingController::class, 'destroy']);

    // PEMBAYARAN
    Route::post('/bookings/{bookingId}/payment', [PaymentController::class, 'store']);
    Route::get('/bookings/{bookingId}/payment', [PaymentController::class, 'show']);

    // E-TICKET
    Route::get('/bookings/{bookingId}/tickets', [ETicketController::class, 'index']);
});
