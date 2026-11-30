<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum StatusPembayaran: string implements HasColor, HasLabel
{
    case BelumBayar = 'belum_bayar';
    case Lunas = 'lunas';

    public function getLabel(): string
    {
        return match ($this) {
            self::BelumBayar => 'Belum Bayar',
            self::Lunas => 'Lunas',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::BelumBayar => 'warning',
            self::Lunas => 'success',
        };
    }

    /**
     * Pasangan value => label untuk pilihan di Blade dan aturan validasi.
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $case): array => [$case->value => $case->getLabel()])
            ->all();
    }
}
