<?php

namespace App\Filament\Resources\Orders\Tables;

use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\FontFamily;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kode_po')
                    ->label('Kode PO')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Kode PO disalin')
                    ->fontFamily(FontFamily::Mono)
                    ->weight(FontWeight::Bold),
                TextColumn::make('nama_pemesan')
                    ->label('Pemesan')
                    ->searchable(),
                TextColumn::make('no_wa')
                    ->label('WhatsApp')
                    ->searchable(),
                TextColumn::make('tanggal_ambil')
                    ->label('Tanggal ambil')
                    ->date('d/m/Y')
                    ->sortable(),
                TextColumn::make('lokasi_ambil')
                    ->label('Lokasi')
                    ->limit(30)
                    ->toggleable(),
                TextColumn::make('items_count')
                    ->label('Item')
                    ->counts('items'),
                TextColumn::make('total_harga')
                    ->label('Total')
                    ->money('IDR', locale: 'id', decimalPlaces: 0)
                    ->fontFamily(FontFamily::Mono)
                    ->weight(FontWeight::Bold)
                    ->sortable(),
                TextColumn::make('metode_pembayaran')
                    ->label('Metode')
                    ->badge(),
                TextColumn::make('status_pembayaran')
                    ->label('Pembayaran')
                    ->badge(),
                TextColumn::make('status_pesanan')
                    ->label('Pesanan')
                    ->badge(),
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('tanggal_ambil', 'desc')
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([]);
    }
}
