<?php

namespace App\Filament\Resources\Menus\Schemas;

use App\Enums\KategoriMenu;
use App\Models\Menu;
use Closure;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Image;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontFamily;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\TextSize;

class MenuForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['lg' => 2])
            ->components([
                Section::make('Foto Menu')
                    ->schema([
                        Image::make(
                            url: fn (?Menu $record): string => $record?->gambar_url ?? asset('images/placeholder-menu.png'),
                            alt: fn (?Menu $record): string => $record?->nama_menu ?? 'Foto menu',
                        )
                            ->imageHeight('12rem'),
                        FileUpload::make('gambar')
                            ->label('Unggah foto baru')
                            ->image()
                            ->disk('public')
                            ->directory('menu')
                            ->maxSize(2048)
                            ->helperText('Kosongkan bila tidak ingin mengganti foto. Maksimal 2 MB.')
                            ->afterStateHydrated(fn (FileUpload $component) => $component->state([]))
                            ->dehydrated(fn (mixed $state): bool => filled($state)),
                    ])
                    ->columnSpan(1),
                Section::make('Detail Menu')
                    ->schema([
                        TextInput::make('nama_menu')
                            ->label('Nama menu')
                            ->required()
                            ->maxLength(100)
                            ->unique(ignoreRecord: true),
                        Select::make('kategori')
                            ->label('Kategori')
                            ->options(KategoriMenu::class)
                            ->required(),
                        Textarea::make('deskripsi')
                            ->label('Deskripsi')
                            ->rows(4),
                        Toggle::make('is_available')
                            ->label('Tersedia untuk dipesan')
                            ->default(true),
                    ])
                    ->columnSpan(1),
                Section::make('Harga')
                    ->description('Harga jual dihitung otomatis dari harga dasar ditambah kode pembeda dan harus unik.')
                    ->columns(['md' => 3])
                    ->schema([
                        TextInput::make('harga_dasar')
                            ->label('Harga dasar')
                            ->prefix('Rp')
                            ->numeric()
                            ->required()
                            ->minValue(0)
                            ->live(debounce: 400),
                        TextInput::make('kode_pembeda')
                            ->label('Kode pembeda')
                            ->prefix('Rp')
                            ->numeric()
                            ->required()
                            ->minValue(0)
                            ->default(0)
                            ->live(debounce: 400)
                            ->helperText('Isi 0 bila harga dasar belum dipakai menu lain, atau kelipatan 100 bila bentrok.')
                            ->rules([
                                fn (Get $get, ?Menu $record): Closure => function (string $attribute, mixed $value, Closure $fail) use ($get, $record): void {
                                    $hargaJual = (int) $get('harga_dasar') + (int) $value;

                                    $menuBentrok = Menu::query()
                                        ->where('harga_jual', $hargaJual)
                                        ->when($record, fn ($query) => $query->whereKeyNot($record->getKey()))
                                        ->first();

                                    if ($menuBentrok) {
                                        $fail('Harga jual '.self::formatRupiah($hargaJual).' sudah dipakai menu '.$menuBentrok->nama_menu.'. Ubah kode pembeda.');
                                    }
                                },
                            ]),
                        Section::make()
                            ->schema([
                                Text::make('Harga jual'),
                                Text::make(fn (Get $get): string => self::formatRupiah((int) $get('harga_dasar') + (int) $get('kode_pembeda')))
                                    ->fontFamily(FontFamily::Mono)
                                    ->weight(FontWeight::Bold)
                                    ->size(TextSize::Large),
                            ])
                            ->compact()
                            ->secondary(),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function formatRupiah(int $nominal): string
    {
        return 'Rp '.number_format($nominal, 0, ',', '.');
    }
}
