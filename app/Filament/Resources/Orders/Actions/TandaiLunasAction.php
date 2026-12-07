<?php

namespace App\Filament\Resources\Orders\Actions;

use App\Enums\MetodePembayaran;
use App\Enums\StatusPembayaran;
use App\Enums\StatusPesanan;
use App\Filament\Resources\Orders\Tables\OrdersTable;
use App\Models\Order;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Livewire\Component;

/**
 * Aksi untuk menandai satu PO lunas setelah admin mencocokkan mutasi QRIS atau transfer.
 */
class TandaiLunasAction
{
    public static function make(): Action
    {
        return Action::make('tandaiLunas')
            ->label('Tandai Lunas')
            ->icon(Heroicon::OutlinedCheckBadge)
            ->color('success')
            ->visible(fn (Order $record): bool => self::bisaDitandaiLunas($record))
            ->modalIcon(Heroicon::OutlinedCheckBadge)
            ->modalHeading(fn (Order $record): string => 'Tandai lunas '.$record->kode_po)
            ->modalDescription(fn (Order $record): string => 'Total yang harus diterima '.OrdersTable::formatRupiah($record->total_harga).'. Pastikan nominal mutasi sama persis sebelum menandai lunas.')
            ->fillForm(fn (Order $record): array => [
                'metode_pembayaran' => $record->metode_pembayaran,
            ])
            ->schema([
                Select::make('metode_pembayaran')
                    ->label('Metode pembayaran aktual')
                    ->options(MetodePembayaran::class)
                    ->required(),
            ])
            ->modalSubmitActionLabel('Ya, tandai lunas')
            ->action(function (Order $record, array $data, Component $livewire): void {
                $record->update([
                    'status_pembayaran' => StatusPembayaran::Lunas,
                    'metode_pembayaran' => $data['metode_pembayaran'],
                ]);

                Notification::make()
                    ->title('Pembayaran '.$record->kode_po.' tercatat lunas')
                    ->success()
                    ->send();

                $livewire->dispatch('refresh-sidebar');
            });
    }

    public static function bisaDitandaiLunas(Order $order): bool
    {
        return $order->status_pembayaran === StatusPembayaran::BelumBayar
            && $order->status_pesanan !== StatusPesanan::Dibatalkan;
    }
}
