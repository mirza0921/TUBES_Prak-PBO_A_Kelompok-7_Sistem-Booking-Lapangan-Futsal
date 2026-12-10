<?php
namespace App\Enums;
enum BookingStatus: string {
    case PENDING = 'PENDING';
    case CONFIRMED = 'CONFIRMED';
    case COMPLETED = 'COMPLETED';
    case CANCELLED = 'CANCELLED';
    public function label(): string { return match($this) { self::PENDING=>'Menunggu', self::CONFIRMED=>'Dikonfirmasi', self::COMPLETED=>'Selesai', self::CANCELLED=>'Dibatalkan' }; }
    public function canBeCancelled(): bool { return in_array($this, [self::PENDING, self::CONFIRMED], true); }
    public function canBeConfirmed(): bool { return $this === self::PENDING; }
    public function isActive(): bool { return in_array($this, [self::PENDING, self::CONFIRMED], true); }
}
