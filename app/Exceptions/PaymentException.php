<?php
namespace App\Exceptions;
use RuntimeException;
class PaymentException extends RuntimeException {
    public function __construct(public readonly int $bookingId, public readonly float $expectedAmount, public readonly float $submittedAmount, string $message = 'Nominal pembayaran tidak sesuai.') { parent::__construct($message); }
}
