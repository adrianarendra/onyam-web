<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum KategoriMenu: string implements HasColor, HasLabel
{
    case OnyamBread = 'Onyam Bread';
    case OnyamRice = 'Onyam Rice';

    public function getLabel(): string
    {
        return match ($this) {
            self::OnyamBread => 'Onyam Bread',
            self::OnyamRice => 'Onyam Rice',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::OnyamBread => 'warning',
            self::OnyamRice => 'success',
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
