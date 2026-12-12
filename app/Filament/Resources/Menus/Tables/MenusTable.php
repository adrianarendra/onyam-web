<?php

namespace App\Filament\Resources\Menus\Tables;

use App\Enums\KategoriMenu;
use App\Models\Menu;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Support\Enums\FontFamily;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class MenusTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('gambar_url')
                    ->label('Foto')
                    ->square()
                    ->imageSize(76),
                TextColumn::make('nama_menu')
                    ->label('Nama menu')
                    ->searchable()
                    ->sortable()
                    ->weight(FontWeight::Bold)
                    ->description(fn (Menu $record): ?string => filled($record->deskripsi) ? Str::limit($record->deskripsi, 60) : null)
                    ->wrap(),
                TextColumn::make('kategori')
                    ->label('Kategori')
                    ->badge(),
                TextColumn::make('harga_dasar')
                    ->label('Harga dasar')
                    ->money('IDR', locale: 'id', decimalPlaces: 0)
                    ->fontFamily(FontFamily::Mono)
                    ->sortable(),
                TextColumn::make('kode_pembeda')
                    ->label('Kode pembeda')
                    ->numeric(locale: 'id')
                    ->fontFamily(FontFamily::Mono)
                    ->sortable(),
                TextColumn::make('harga_jual')
                    ->label('Harga jual')
                    ->money('IDR', locale: 'id', decimalPlaces: 0)
                    ->fontFamily(FontFamily::Mono)
                    ->weight(FontWeight::Bold)
                    ->sortable(),
                ToggleColumn::make('is_available')
                    ->label('Tersedia'),
                TextColumn::make('order_items_count')
                    ->label('Dipesan')
                    ->counts('orderItems')
                    ->suffix(' kali')
                    ->sortable(),
            ])
            ->defaultSort('harga_jual')
            ->stackedOnMobile()
            ->filters([
                SelectFilter::make('kategori')
                    ->label('Kategori')
                    ->options(KategoriMenu::class),
                TernaryFilter::make('is_available')
                    ->label('Ketersediaan')
                    ->trueLabel('Tersedia')
                    ->falseLabel('Tidak tersedia'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->hidden(fn (Menu $record): bool => $record->orderItems()->exists()),
            ])
            ->toolbarActions([]);
    }
}
