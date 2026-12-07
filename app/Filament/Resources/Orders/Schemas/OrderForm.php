<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Enums\MetodePembayaran;
use App\Enums\StatusPembayaran;
use App\Enums\StatusPesanan;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['lg' => 2])
            ->components([
                Section::make('Data Pemesan')
                    ->schema([
                        TextInput::make('kode_po')
                            ->label('Kode PO')
                            ->placeholder('Dibuat otomatis saat disimpan')
                            ->disabled()
                            ->dehydrated(false),
                        TextInput::make('nama_pemesan')
                            ->label('Nama pemesan')
                            ->required()
                            ->maxLength(100),
                        TextInput::make('no_wa')
                            ->label('Nomor WhatsApp')
                            ->tel()
                            ->required()
                            ->maxLength(20)
                            ->regex('/^(08|628)\d{8,12}$/')
                            ->validationMessages([
                                'regex' => 'Format nomor WhatsApp tidak valid.',
                            ])
                            ->placeholder('08xxxxxxxxxx'),
                        DatePicker::make('tanggal_ambil')
                            ->label('Tanggal ambil / antar')
                            ->required()
                            ->native(false)
                            ->displayFormat('d/m/Y'),
                        TextInput::make('lokasi_ambil')
                            ->label('Lokasi ambil / antar')
                            ->required()
                            ->maxLength(100)
                            ->datalist(config('onyam.titik_ambil'))
                            ->default(config('onyam.titik_ambil')[0] ?? null),
                        Textarea::make('catatan')
                            ->label('Catatan')
                            ->maxLength(500)
                            ->rows(3),
                    ])
                    ->columnSpan(1),
                Section::make('Pembayaran dan Status')
                    ->description('Total harga dihitung otomatis dari item pesanan.')
                    ->schema([
                        Select::make('metode_pembayaran')
                            ->label('Metode pembayaran')
                            ->options(MetodePembayaran::class)
                            ->default(MetodePembayaran::Qris)
                            ->required(),
                        Select::make('status_pembayaran')
                            ->label('Status pembayaran')
                            ->options(StatusPembayaran::class)
                            ->default(StatusPembayaran::BelumBayar)
                            ->required(),
                        Select::make('status_pesanan')
                            ->label('Status pesanan')
                            ->options(StatusPesanan::class)
                            ->default(StatusPesanan::Menunggu)
                            ->required(),
                    ])
                    ->columnSpan(1),
            ]);
    }
}
