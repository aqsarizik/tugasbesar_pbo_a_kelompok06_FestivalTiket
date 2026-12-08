<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class ETicketController extends Controller
{
    public function index(Request $request, string $bookingId)
    {
        $booking = Booking::with('bookingDetails.eTickets')
            ->where('user_id', $request->user()->id)
            ->find($bookingId);

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Booking tidak ditemukan',
            ], 404);
        }

        if ($booking->status !== \App\Enums\BookingStatus::PAID) {
            return response()->json([
                'success' => false,
                'message' => 'E-Ticket hanya tersedia setelah pembayaran berhasil',
            ], 422);
        }

        $tickets = $booking->bookingDetails
            ->flatMap(fn ($detail) => $detail->eTickets);

        return response()->json([
            'success' => true,
            'message' => 'Daftar E-Ticket berhasil diambil',
            'data' => $tickets->values(),
        ]);
    }
}
