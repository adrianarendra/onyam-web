<?php

namespace App\Filament\Widgets;

use App\Models\Menu;
use Filament\Support\Enums\FontFamily;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

/**
 * Jumlah porsi terjual per menu dari PO yang tidak dibatalkan (SPEC.md Bagian 6.B.3).
 */
class RekapTerjualPerMenu extends TableWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        $poAktif = fn (Builder $item): Builder => $item->whereHas('order', fn (Builder $order) => $order->aktif());

        return $table
            ->heading('Terjual per Menu')
            ->description('Dihitung dari PO yang tidak dibatalkan.')
            ->query(
                Menu::query()
                    ->withSum(['orderItems as terjual' => $poAktif], 'qty')
                    ->withSum(['orderItems as nilai_pesanan' => $poAktif], 'subtotal')
            )
            ->defaultSort('terjual', 'desc')
            ->paginated(false)
            ->stackedOnMobile()
            ->columns([
                ImageColumn::make('gambar_url')
                    ->label('')
                    ->circular()
                    ->imageSize(56),
                TextColumn::make('nama_menu')
                    ->label('Menu')
                    ->weight('bold'),
                TextColumn::make('kategori')
                    ->label('Kategori')
                    ->badge(),
                TextColumn::make('harga_jual')
                    ->label('Harga Jual')
                    ->fontFamily(FontFamily::Mono)
                    ->formatStateUsing(fn (int $state): string => RekapPoOverview::rupiah($state)),
                TextColumn::make('terjual')
                    ->label('Terjual')
                    ->default(0)
                    ->suffix(' porsi')
                    ->fontFamily(FontFamily::Mono)
                    ->sortable(),
                TextColumn::make('nilai_pesanan')
                    ->label('Nilai Pesanan')
                    ->default(0)
                    ->fontFamily(FontFamily::Mono)
                    ->formatStateUsing(fn ($state): string => RekapPoOverview::rupiah((int) $state))
                    ->sortable(),
            ]);
    }
}
