<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum MetodePembayaran: string implements HasColor, HasLabel
{
    case Qris = 'qris';
    case Cash = 'cash';
    case Transfer = 'transfer';

    public function getLabel(): string
    {
        return match ($this) {
            self::Qris => 'QRIS',
            self::Cash => 'Tunai',
            self::Transfer => 'Transfer Bank',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Qris => 'info',
            self::Cash => 'gray',
            self::Transfer => 'primary',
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
