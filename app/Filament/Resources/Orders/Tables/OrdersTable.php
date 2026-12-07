<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Enums\MetodePembayaran;
use App\Enums\StatusPembayaran;
use App\Enums\StatusPesanan;
use App\Filament\Resources\Orders\Actions\TandaiLunasAction;
use App\Filament\Resources\Orders\Actions\TandaiLunasBulkAction;
use App\Filament\Resources\Orders\Actions\UbahStatusPesananAction;
use Filament\Actions\ActionGroup;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Support\Enums\FontFamily;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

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
                    ->sortable()
                    ->searchable(query: function (Builder $query, string $search): Builder {
                        $nominal = self::nominalDariKataKunci($search);

                        return $nominal === null ? $query : $query->nominal($nominal);
                    }),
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
            ->stackedOnMobile()
            ->splitSearchTerms(false)
            ->searchPlaceholder('Cari kode PO, nama, WA, atau nominal')
            ->filters([
                Filter::make('nominal')
                    ->schema([
                        TextInput::make('nominal')
                            ->label('Nominal mutasi (Rp)')
                            ->numeric()
                            ->minValue(0)
                            ->helperText('Bisa muncul lebih dari satu PO bila nominalnya kembar. Cocokkan nama, nomor WA, dan waktu bayar.'),
                    ])
                    ->query(fn (Builder $query, array $data): Builder => $query->when(
                        filled($data['nominal'] ?? null),
                        fn (Builder $query): Builder => $query->nominal((int) $data['nominal']),
                    ))
                    ->indicateUsing(fn (array $data): ?string => filled($data['nominal'] ?? null)
                        ? 'Nominal: '.self::formatRupiah((int) $data['nominal'])
                        : null),
                SelectFilter::make('status_pembayaran')
                    ->label('Status pembayaran')
                    ->options(StatusPembayaran::class),
                SelectFilter::make('status_pesanan')
                    ->label('Status pesanan')
                    ->options(StatusPesanan::class),
                SelectFilter::make('metode_pembayaran')
                    ->label('Metode pembayaran')
                    ->options(MetodePembayaran::class),
                Filter::make('tanggal_ambil')
                    ->schema([
                        DatePicker::make('dari')
                            ->label('Tanggal ambil dari')
                            ->native(false)
                            ->displayFormat('d/m/Y'),
                        DatePicker::make('sampai')
                            ->label('Tanggal ambil sampai')
                            ->native(false)
                            ->displayFormat('d/m/Y'),
                    ])
                    ->query(fn (Builder $query, array $data): Builder => $query
                        ->when($data['dari'] ?? null, fn (Builder $query, string $dari): Builder => $query->whereDate('tanggal_ambil', '>=', $dari))
                        ->when($data['sampai'] ?? null, fn (Builder $query, string $sampai): Builder => $query->whereDate('tanggal_ambil', '<=', $sampai)))
                    ->indicateUsing(function (array $data): array {
                        $indikator = [];

                        if (filled($data['dari'] ?? null)) {
                            $indikator[] = 'Ambil dari '.Carbon::parse($data['dari'])->format('d/m/Y');
                        }

                        if (filled($data['sampai'] ?? null)) {
                            $indikator[] = 'Ambil sampai '.Carbon::parse($data['sampai'])->format('d/m/Y');
                        }

                        return $indikator;
                    }),
            ])
            ->recordActions([
                TandaiLunasAction::make()
                    ->button(),
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make(),
                    UbahStatusPesananAction::make(),
                ]),
            ])
            ->toolbarActions([
                TandaiLunasBulkAction::make(),
            ]);
    }

    /**
     * Mengubah kata kunci seperti "30000", "30.000", atau "Rp 30.000" menjadi nominal.
     * Mengembalikan null bila kata kunci bukan angka.
     */
    public static function nominalDariKataKunci(string $kataKunci): ?int
    {
        $angka = preg_replace('/(rp|\.|\s|\x{00A0})/iu', '', $kataKunci);

        return ($angka !== '' && ctype_digit($angka)) ? (int) $angka : null;
    }

    public static function formatRupiah(int $nominal): string
    {
        return 'Rp '.number_format($nominal, 0, ',', '.');
    }
}
