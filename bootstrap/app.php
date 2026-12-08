<?php

use App\Exceptions\BookingNotFoundException;
use App\Exceptions\PaymentFailedException;
use App\Exceptions\TicketQuotaExceededException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->render(function (BookingNotFoundException $e, Request $request) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'booking_id' => $e->getBookingId(),
            ], 404);
        });

        $exceptions->render(function (TicketQuotaExceededException $e, Request $request) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        });

        $exceptions->render(function (PaymentFailedException $e, Request $request) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'booking_code' => $e->getBookingCode(),
            ], 422);
        });
    })->create();
