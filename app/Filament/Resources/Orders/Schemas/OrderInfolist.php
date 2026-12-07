<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Models\Order;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Image;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontFamily;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\TextSize;
use Filament\Support\Icons\Heroicon;

class OrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['lg' => 2])
            ->components([
                Section::make('Data Pemesan')
                    ->columns(['sm' => 2])
                    ->schema([
                        TextEntry::make('kode_po')
                            ->label('Kode PO')
                            ->fontFamily(FontFamily::Mono)
                            ->weight(FontWeight::Bold)
                            ->size(TextSize::Large)
                            ->copyable()
                            ->copyMessage('Kode PO disalin')
                            ->columnSpanFull(),
                        TextEntry::make('nama_pemesan')
                            ->label('Nama pemesan'),
                        TextEntry::make('no_wa')
                            ->label('Nomor WhatsApp')
                            ->fontFamily(FontFamily::Mono)
                            ->icon(Heroicon::OutlinedChatBubbleLeftEllipsis)
                            ->color('primary')
                            ->url(fn (Order $record): string => 'https://wa.me/'.self::nomorWaInternasional($record->no_wa))
                            ->openUrlInNewTab()
                            ->helperText('Klik untuk membuka WhatsApp pemesan.'),
                        TextEntry::make('tanggal_ambil')
                            ->label('Tanggal ambil / antar')
                            ->date('d/m/Y'),
                        TextEntry::make('lokasi_ambil')
                            ->label('Lokasi ambil / antar'),
                        TextEntry::make('catatan')
                            ->label('Catatan')
                            ->placeholder('Tidak ada catatan')
                            ->columnSpanFull(),
                    ])
                    ->columnSpan(1),
                Group::make([
                    Section::make('Pembayaran')
                        ->columns(['sm' => 2])
                        ->schema([
                            TextEntry::make('total_harga')
                                ->label('Total bayar')
                                ->money('IDR', locale: 'id', decimalPlaces: 0)
                                ->fontFamily(FontFamily::Mono)
                                ->weight(FontWeight::Bold)
                                ->size(TextSize::Large)
                                ->columnSpanFull(),
                            TextEntry::make('metode_pembayaran')
                                ->label('Metode pembayaran')
                                ->badge(),
                            TextEntry::make('status_pembayaran')
                                ->label('Status pembayaran')
                                ->badge(),
                            TextEntry::make('status_pesanan')
                                ->label('Status pesanan')
                                ->badge(),
                            TextEntry::make('created_at')
                                ->label('Dicatat pada')
                                ->dateTime('d/m/Y H:i'),
                        ]),
                    Section::make('QRIS')
                        ->schema([
                            Image::make(
                                url: asset(config('onyam.qris_path')),
                                alt: 'QRIS '.config('onyam.nama_usaha'),
                            )
                                ->imageHeight('14rem')
                                ->alignCenter(),
                            Text::make('Cocokkan nominal mutasi dengan total di atas.')
                                ->color('neutral'),
                        ]),
                ])
                    ->columnSpan(1),
            ]);
    }

    /**
     * Mengubah nomor 08xxx menjadi 628xxx untuk tautan wa.me.
     */
    public static function nomorWaInternasional(string $nomorWa): string
    {
        return preg_replace('/^0/', '62', $nomorWa);
    }
}
