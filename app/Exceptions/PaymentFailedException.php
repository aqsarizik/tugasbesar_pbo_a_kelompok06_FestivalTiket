<?php

namespace App\Exceptions;

class PaymentFailedException extends FestivalException
{
    protected string $bookingCode;

    public function __construct(string $bookingCode)
    {
        $this->bookingCode = $bookingCode;

        parent::__construct(
            "Pembayaran untuk booking {$bookingCode} gagal."
        );
    }

    public function getBookingCode(): string
    {
        return $this->bookingCode;
    }
}
