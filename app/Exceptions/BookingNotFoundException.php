<?php

namespace App\Exceptions;

class BookingNotFoundException extends FestivalException
{
    protected int $bookingId;

    public function __construct(int $bookingId)
    {
        $this->bookingId = $bookingId;

        parent::__construct(
            "Booking dengan ID {$bookingId} tidak ditemukan."
        );
    }

    public function getBookingId(): int
    {
        return $this->bookingId;
    }
}
