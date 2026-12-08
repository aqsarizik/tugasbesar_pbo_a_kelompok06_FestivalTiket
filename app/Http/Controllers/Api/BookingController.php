<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\TicketCategory;
use App\Exceptions\BookingNotFoundException;
use App\Exceptions\TicketQuotaExceededException;
use App\Enums\BookingStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $bookings = Booking::with('bookingDetails.ticketCategory', 'payment')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar booking berhasil diambil',
            'data' => $bookings,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.ticket_category_id' => 'required|exists:ticket_categories,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $booking = DB::transaction(function () use ($validated, $request) {
            $total = 0;
            $details = [];

            foreach ($validated['items'] as $item) {
                $category = TicketCategory::whereKey($item['ticket_category_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $quantity = $item['quantity'];
                $available = $category->quota - $category->sold;

                if ($quantity > $available) {
                    throw new TicketQuotaExceededException(
                        $quantity,
                        $available
                    );
                }

                $subtotal = $category->price * $quantity;
                $total += $subtotal;

                $details[] = [
                    'ticket_category_id' => $category->id,
                    'quantity' => $quantity,
                    'unit_price' => $category->price,
                    'subtotal' => $subtotal,
                ];

                $category->increment('sold', $quantity);
            }

            $booking = Booking::create([
                'user_id' => $request->user()->id,
                'booking_code' => 'FT-' . strtoupper(Str::random(10)),
                'total_amount' => $total,
                'status' => BookingStatus::PENDING,
            ]);

            foreach ($details as $detail) {
                BookingDetail::create([
                    'booking_id' => $booking->id,
                    ...$detail,
                ]);
            }

            return $booking;
        });

        return response()->json([
            'success' => true,
            'message' => 'Booking berhasil dibuat',
            'data' => $booking->load('bookingDetails.ticketCategory'),
        ], 201);
    }

    public function show(Request $request, string $id)
    {
        $booking = Booking::with('bookingDetails.ticketCategory', 'payment')
            ->where('user_id', $request->user()->id)
            ->whereKey($id)
            ->first();

        if (!$booking) {
            throw new BookingNotFoundException($id);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail booking berhasil diambil',
            'data' => $booking,
        ]);
    }

    public function destroy(Request $request, string $id)
    {
        $booking = Booking::with('bookingDetails.ticketCategory')
            ->where('user_id', $request->user()->id)
            ->whereKey($id)
            ->first();

        if (!$booking) {
            throw new BookingNotFoundException($id);
        }

        if ($booking->status !== BookingStatus::PENDING) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya booking pending yang dapat dibatalkan',
            ], 422);
        }

        DB::transaction(function () use ($booking) {
            foreach ($booking->bookingDetails as $detail) {
                $detail->ticketCategory->decrement('sold', $detail->quantity);
            }

            $booking->status = BookingStatus::CANCELLED;
            $booking->save();
        });

        return response()->json([
            'success' => true,
            'message' => 'Booking berhasil dibatalkan',
        ]);
    }
}
