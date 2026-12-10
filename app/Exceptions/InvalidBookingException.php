<?php
namespace App\Exceptions;
use RuntimeException;
class InvalidBookingException extends RuntimeException {
    public function __construct(public readonly string $reason, public readonly array $bookingData = []) { parent::__construct($reason); }
}
