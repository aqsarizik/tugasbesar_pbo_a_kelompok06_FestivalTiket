<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Exceptions\PaymentFailedException;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    protected PaymentService $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    public function store(Request $request, string $bookingId)
    {
        $validated = $request->validate([
            'payment_method' => 'required|in:bank_transfer,e_wallet',
        ]);

        $booking = Booking::where('user_id', $request->user()->id)
            ->with('bookingDetails')
            ->findOrFail($bookingId);

        if ($booking->status !== \App\Enums\BookingStatus::PENDING) {
            return response()->json([
                'success' => false,
                'message' => 'Booking tidak dapat dibayar',
            ], 422);
        }

        if ($booking->payment()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Booking sudah memiliki pembayaran',
            ], 422);
        }

        $payment = new Payment([
            'booking_id' => $booking->id,
            'payment_method' => $validated['payment_method'],
            'amount' => $booking->total_amount,
            'status' => 'pending',
        ]);

        if (!$this->paymentService->process($payment)) {
            throw new PaymentFailedException($booking->booking_code);
        }

        $result = DB::transaction(function () use ($booking, $payment) {
            $payment->status = 'success';
            $payment->paid_at = now();
            $payment->save();

            $booking->status = \App\Enums\BookingStatus::PAID;
            $booking->save();

            $tickets = [];

            foreach ($booking->bookingDetails as $detail) {
                for ($i = 0; $i < $detail->quantity; $i++) {
                    $tickets[] = $detail->eTickets()->create([
                        'ticket_code' => 'ET-' . strtoupper(Str::random(12)),
                        'status' => 'active',
                    ]);
                }
            }

            return [
                'payment' => $payment,
                'tickets' => $tickets,
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran berhasil dan E-Ticket telah dibuat',
            'data' => [
                'payment' => $result['payment'],
                'e_tickets' => $result['tickets'],
            ],
        ], 201);
    }

    public function show(Request $request, string $bookingId)
    {
        $booking = Booking::where('user_id', $request->user()->id)
            ->with('payment')
            ->findOrFail($bookingId);

        return response()->json([
            'success' => true,
            'message' => 'Data pembayaran berhasil diambil',
            'data' => $booking->payment,
        ]);
    }
}
