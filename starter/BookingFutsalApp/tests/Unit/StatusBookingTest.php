<?php

namespace Tests\Unit;

use App\Enums\StatusBooking;
use PHPUnit\Framework\TestCase;

class StatusBookingTest extends TestCase
{
    public function test_booking_menunggu_bisa_dibatalkan(): void
    {
        $this->assertTrue(StatusBooking::Menunggu->bisaDibatalkan());
    }

    public function test_booking_selesai_tidak_bisa_dibatalkan(): void
    {
        $this->assertFalse(StatusBooking::Selesai->bisaDibatalkan());
    }

    public function test_booking_yang_sudah_dibatalkan_tidak_bisa_dibatalkan_lagi(): void
    {
        $this->assertFalse(StatusBooking::Dibatalkan->bisaDibatalkan());
    }

    public function test_label_status_sesuai(): void
    {
        $this->assertSame('Menunggu dimainkan', StatusBooking::Menunggu->label());
    }
}