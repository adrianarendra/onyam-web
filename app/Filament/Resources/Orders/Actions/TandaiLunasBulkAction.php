<?php

namespace App\Filament\Resources\Orders\Actions;

use App\Enums\StatusPembayaran;
use App\Models\Order;
use Filament\Actions\BulkAction;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Component;

/**
 * Menandai banyak PO lunas sekaligus. Hanya PO belum bayar yang tidak dibatalkan yang diproses.
 */
class TandaiLunasBulkAction
{
    public static function make(): BulkAction
    {
        return BulkAction::make('tandaiLunasMassal')
            ->label('Tandai Lunas')
            ->icon(Heroicon::OutlinedCheckBadge)
            ->color('success')
            ->requiresConfirmation()
            ->modalHeading('Tandai lunas PO terpilih')
            ->modalDescription('Hanya PO yang belum bayar dan tidak dibatalkan yang akan diproses. PO lain dilewati.')
            ->modalSubmitActionLabel('Ya, tandai lunas')
            ->action(function (Collection $records, Component $livewire): void {
                $poDiproses = $records->filter(fn (Order $order): bool => TandaiLunasAction::bisaDitandaiLunas($order));

                $poDiproses->each(fn (Order $order) => $order->update([
                    'status_pembayaran' => StatusPembayaran::Lunas,
                ]));

                $jumlahDilewati = $records->count() - $poDiproses->count();

                Notification::make()
                    ->title($poDiproses->count().' PO ditandai lunas')
                    ->body($jumlahDilewati > 0 ? $jumlahDilewati.' PO dilewati karena sudah lunas atau dibatalkan.' : null)
                    ->success()
                    ->send();

                $livewire->dispatch('refresh-sidebar');
            })
            ->deselectRecordsAfterCompletion();
    }
}
