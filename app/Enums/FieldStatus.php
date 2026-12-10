<?php
namespace App\Enums;
enum FieldStatus: string {
    case AVAILABLE = 'AVAILABLE';
    case MAINTENANCE = 'MAINTENANCE';
    case INACTIVE = 'INACTIVE';
    public function label(): string { return match($this) { self::AVAILABLE=>'Tersedia', self::MAINTENANCE=>'Pemeliharaan', self::INACTIVE=>'Tidak Aktif' }; }
    public function canBeBooked(): bool { return $this === self::AVAILABLE; }
}
