<?php
namespace Tests\Unit;
use PHPUnit\Framework\TestCase;
use App\Enums\BookingStatus; use App\Enums\FieldStatus; use App\Enums\PaymentStatus;
class EnumBehaviorTest extends TestCase {
 public function test_enum_behaviors_are_correct(): void {
  self::assertTrue(BookingStatus::PENDING->canBeCancelled());
  self::assertFalse(BookingStatus::CANCELLED->isActive());
  self::assertTrue(FieldStatus::AVAILABLE->canBeBooked());
  self::assertFalse(FieldStatus::MAINTENANCE->canBeBooked());
  self::assertTrue(PaymentStatus::PAID->isSuccessful());
  self::assertTrue(PaymentStatus::WAITING_VERIFICATION->canBeVerified());
 }
}
