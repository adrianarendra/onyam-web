<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class OrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('kode_po'),
                TextEntry::make('nama_pemesan'),
                TextEntry::make('no_wa'),
                TextEntry::make('tanggal_ambil')
                    ->date(),
                TextEntry::make('lokasi_ambil'),
                TextEntry::make('metode_pembayaran')
                    ->badge(),
                TextEntry::make('status_pembayaran')
                    ->badge(),
                TextEntry::make('status_pesanan')
                    ->badge(),
                TextEntry::make('total_harga')
                    ->numeric(),
                TextEntry::make('catatan')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
