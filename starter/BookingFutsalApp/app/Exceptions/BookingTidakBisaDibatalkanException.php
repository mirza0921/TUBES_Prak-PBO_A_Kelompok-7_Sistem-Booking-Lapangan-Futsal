<?php

namespace App\Exceptions;

use App\Enums\StatusBooking;
use RuntimeException;

class BookingTidakBisaDibatalkanException extends RuntimeException
{
    public function __construct(public readonly StatusBooking $status)
    {
        parent::__construct("Booking dengan status '{$status->label()}' tidak bisa dibatalkan.");
    }
}