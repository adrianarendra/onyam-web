<?php

namespace App\Filament\Resources\Orders\RelationManagers;

use App\Filament\Resources\Orders\Tables\OrdersTable;
use App\Models\Menu;
use App\Models\OrderItem;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontFamily;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rules\Unique;

/**
 * Item pesanan pada satu PO. harga_satuan dan subtotal diisi Model OrderItem,
 * dan total PO dihitung ulang otomatis setiap item disimpan atau dihapus.
 */
class ItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';

    protected static ?string $title = 'Item Pesanan';

    protected static ?string $modelLabel = 'item pesanan';

    protected static ?string $pluralModelLabel = 'item pesanan';

    /**
     * Item tetap bisa dikelola dari halaman detail PO (bawaan Filament: hanya baca di halaman View).
     */
    public function isReadOnly(): bool
    {
        return false;
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('menu_id')
                    ->label('Menu')
                    ->relationship(
                        name: 'menu',
                        titleAttribute: 'nama_menu',
                        modifyQueryUsing: fn (Builder $query, ?OrderItem $record): Builder => $query
                            ->where(fn (Builder $query): Builder => $query
                                ->where('is_available', true)
                                ->when($record, fn (Builder $query): Builder => $query->orWhereKey($record->menu_id)))
                            ->orderBy('nama_menu'),
                    )
                    ->getOptionLabelFromRecordUsing(fn (Menu $record): string => $record->nama_menu.', '.OrdersTable::formatRupiah($record->harga_jual))
                    ->searchable()
                    ->preload()
                    ->required()
                    ->unique(
                        ignoreRecord: true,
                        modifyRuleUsing: fn (Unique $rule, RelationManager $livewire): Unique => $rule->where('order_id', $livewire->getOwnerRecord()->getKey()),
                    )
                    ->validationMessages([
                        'unique' => 'Menu ini sudah ada di PO. Ubah jumlahnya saja.',
                    ]),
                TextInput::make('qty')
                    ->label('Jumlah')
                    ->integer()
                    ->required()
                    ->minValue(1)
                    ->maxValue(50)
                    ->default(1)
                    ->helperText('Harga satuan dan subtotal dihitung otomatis dari harga jual menu.'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('menu.nama_menu')
            ->stackedOnMobile()
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->with('menu'))
            ->columns([
                ImageColumn::make('foto_menu')
                    ->label('Foto')
                    ->state(fn (OrderItem $record): ?string => $record->menu?->gambar_url)
                    ->square()
                    ->imageSize(60),
                TextColumn::make('menu.nama_menu')
                    ->label('Menu')
                    ->weight(FontWeight::Bold),
                TextColumn::make('qty')
                    ->label('Jumlah')
                    ->numeric(),
                TextColumn::make('harga_satuan')
                    ->label('Harga satuan')
                    ->money('IDR', locale: 'id', decimalPlaces: 0)
                    ->fontFamily(FontFamily::Mono),
                TextColumn::make('subtotal')
                    ->label('Subtotal')
                    ->money('IDR', locale: 'id', decimalPlaces: 0)
                    ->fontFamily(FontFamily::Mono)
                    ->weight(FontWeight::Bold)
                    ->summarize(
                        Sum::make()
                            ->label('Total')
                            ->money('IDR', locale: 'id', decimalPlaces: 0),
                    ),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Tambah item')
                    ->after(fn (RelationManager $livewire) => $livewire->dispatch('itemPesananBerubah')),
            ])
            ->recordActions([
                EditAction::make()
                    ->after(fn (RelationManager $livewire) => $livewire->dispatch('itemPesananBerubah')),
                DeleteAction::make()
                    ->after(fn (RelationManager $livewire) => $livewire->dispatch('itemPesananBerubah')),
            ])
            ->toolbarActions([]);
    }
}
