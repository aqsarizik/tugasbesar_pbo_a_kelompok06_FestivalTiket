<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Enums\BookingStatus;

class BookingStatusTest extends TestCase
{
    public function test_pending_status_has_correct_label(): void
    {
        $this->assertEquals(
            'Menunggu Pembayaran',
            BookingStatus::PENDING->label()
        );
    }

    public function test_paid_status_has_correct_label(): void
    {
        $this->assertEquals(
            'Sudah Dibayar',
            BookingStatus::PAID->label()
        );
    }

    public function test_cancelled_status_has_correct_label(): void
    {
        $this->assertEquals(
            'Dibatalkan',
            BookingStatus::CANCELLED->label()
        );
    }

    public function test_pending_booking_can_be_paid(): void
    {
        $this->assertTrue(BookingStatus::PENDING->canBePaid());
    }

    public function test_paid_booking_cannot_be_paid_again(): void
    {
        $this->assertFalse(BookingStatus::PAID->canBePaid());
    }
}
