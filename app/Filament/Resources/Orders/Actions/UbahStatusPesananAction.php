<?php

namespace App\Filament\Resources\Orders\Actions;

use App\Enums\StatusPesanan;
use App\Models\Order;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Livewire\Component;

/**
 * Mengubah status pesanan: menunggu, diproses, selesai, atau dibatalkan.
 * PO tidak dihapus, PO batal cukup diberi status dibatalkan.
 */
class UbahStatusPesananAction
{
    public static function make(): Action
    {
        return Action::make('ubahStatusPesanan')
            ->label('Ubah Status Pesanan')
            ->icon(Heroicon::OutlinedArrowPath)
            ->color('gray')
            ->modalHeading(fn (Order $record): string => 'Ubah status pesanan '.$record->kode_po)
            ->fillForm(fn (Order $record): array => [
                'status_pesanan' => $record->status_pesanan,
            ])
            ->schema([
                Select::make('status_pesanan')
                    ->label('Status pesanan')
                    ->options(StatusPesanan::class)
                    ->helperText('PO yang dibatalkan tidak dihitung dalam rekap dan tidak bisa ditandai lunas.')
                    ->required(),
            ])
            ->modalSubmitActionLabel('Simpan status')
            ->action(function (Order $record, array $data, Component $livewire): void {
                $record->update(['status_pesanan' => $data['status_pesanan']]);

                Notification::make()
                    ->title('Status '.$record->kode_po.' menjadi '.$record->status_pesanan->getLabel())
                    ->success()
                    ->send();

                $livewire->dispatch('refresh-sidebar');
            });
    }
}
