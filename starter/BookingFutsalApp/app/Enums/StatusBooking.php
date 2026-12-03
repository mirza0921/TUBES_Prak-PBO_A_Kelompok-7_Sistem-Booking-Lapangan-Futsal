<?php

namespace App\Enums;

enum StatusBooking: string
{
    case Menunggu = 'menunggu';
    case Dibatalkan = 'dibatalkan';
    case Selesai = 'selesai';

    public function label(): string
    {
        return match ($this) {
            self::Menunggu => 'Menunggu dimainkan',
            self::Dibatalkan => 'Dibatalkan',
            self::Selesai => 'Selesai dimainkan',
        };
    }

    public function bisaDibatalkan(): bool
    {
        return $this === self::Menunggu;
    }
}