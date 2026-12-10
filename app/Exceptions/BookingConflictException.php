<?php
namespace App\Exceptions;
use RuntimeException;
class BookingConflictException extends RuntimeException {
    public function __construct(public readonly int $fieldId, public readonly string $bookingDate, public readonly string $startTime, public readonly string $endTime) {
        parent::__construct('Jadwal lapangan sudah dipesan.');
    }
}
