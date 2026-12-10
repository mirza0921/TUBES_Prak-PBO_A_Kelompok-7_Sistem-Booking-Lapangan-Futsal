<?php
namespace App\Enums;
enum PaymentStatus: string {
    case UNPAID = 'UNPAID';
    case WAITING_VERIFICATION = 'WAITING_VERIFICATION';
    case PAID = 'PAID';
    case REJECTED = 'REJECTED';
    public function label(): string { return match($this) { self::UNPAID=>'Belum Dibayar', self::WAITING_VERIFICATION=>'Menunggu Verifikasi', self::PAID=>'Lunas', self::REJECTED=>'Ditolak' }; }
    public function isSuccessful(): bool { return $this === self::PAID; }
    public function canBeVerified(): bool { return $this === self::WAITING_VERIFICATION; }
}
